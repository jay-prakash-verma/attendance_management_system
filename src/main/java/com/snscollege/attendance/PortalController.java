package com.snscollege.attendance;

import java.io.IOException;
import java.nio.charset.StandardCharsets;
import java.nio.file.Files;
import java.nio.file.Path;
import java.util.Base64;
import java.util.HashMap;
import java.util.List;
import java.util.Map;
import java.util.UUID;
import java.util.regex.Pattern;
import org.springframework.beans.factory.annotation.Value;
import org.springframework.dao.DuplicateKeyException;
import org.springframework.http.ContentDisposition;
import org.springframework.http.HttpHeaders;
import org.springframework.http.MediaType;
import org.springframework.http.ResponseEntity;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.RequestParam;
import org.springframework.web.servlet.mvc.support.RedirectAttributes;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpSession;

@Controller
public class PortalController {
    private static final Pattern TEACHER_ID = Pattern.compile("\\d+");
    private static final Pattern TEACHER_PASSWORD_SYMBOL = Pattern.compile("[!@#$%^&*(),.?\":{}|<>]");
    private static final int MAX_PHOTO_BYTES = 2 * 1024 * 1024;
    private static final byte[] PNG_SIGNATURE = {(byte) 0x89, 0x50, 0x4e, 0x47, 0x0d, 0x0a, 0x1a, 0x0a};
    private final AttendanceService attendance;
    private final StudentCsvExporter studentCsvExporter;
    private final Path uploadDirectory;

    public PortalController(AttendanceService attendance, StudentCsvExporter studentCsvExporter,
                            @Value("${app.upload-dir:./uploads}") String uploadDirectory) {
        this.attendance = attendance;
        this.studentCsvExporter = studentCsvExporter;
        this.uploadDirectory = Path.of(uploadDirectory).toAbsolutePath().normalize();
    }

    @GetMapping("/")
    public String home() {
        return "index";
    }

    @GetMapping("/login/{role}")
    public String loginPage(@PathVariable String role, Model model) {
        if (!validRole(role)) {
            return "redirect:/";
        }
        addLoginDetails(role, model);
        return "login";
    }

    @PostMapping("/login/{role}")
    public String login(@PathVariable String role, @RequestParam String identifier, @RequestParam String password,
                        HttpServletRequest request, Model model) {
        if (!validRole(role)) {
            return "redirect:/";
        }
        Map<String, Object> user = attendance.authenticate(role, identifier.trim(), password);
        if (user == null) {
            addLoginDetails(role, model);
            model.addAttribute("error", "Invalid username/ID or password.");
            return "login";
        }
        HttpSession session = request.getSession(true);
        request.changeSessionId();
        session.setAttribute("role", role);
        session.setAttribute("userId", user.get("id").toString());
        session.setAttribute("displayName", user.get("name").toString());
        return "redirect:/" + role;
    }

    @GetMapping("/logout")
    public String logout(HttpServletRequest request) {
        if (request.getSession(false) != null) {
            request.getSession(false).invalidate();
        }
        return "redirect:/";
    }

    @GetMapping("/admin")
    public String adminDashboard(Model model, HttpSession session) {
        common(model, session);
        model.addAttribute("summary", attendance.adminSummary());
        return "admin-dashboard";
    }

    @GetMapping("/teacher")
    public String teacherDashboard(Model model, HttpSession session) {
        common(model, session);
        model.addAttribute("today", attendance.todaysTeacherAttendance(userId(session)));
        model.addAttribute("records", attendance.teacherAttendance(userId(session)));
        return "teacher-dashboard";
    }

    @GetMapping("/student")
    public String studentDashboard(Model model, HttpSession session) {
        common(model, session);
        long id = Long.parseLong(userId(session));
        model.addAttribute("student", attendance.student(id));
        model.addAttribute("summary", attendance.studentSummary(id));
        model.addAttribute("records", attendance.studentAttendance(id));
        return "student-dashboard";
    }

    @GetMapping("/student/profile")
    public String studentProfile(Model model, HttpSession session) {
        common(model, session);
        model.addAttribute("student", attendance.student(Long.parseLong(userId(session))));
        return "student-profile";
    }

    @PostMapping("/student/profile")
    public String updateOwnProfile(HttpSession session,
                                   @RequestParam String name, @RequestParam(defaultValue = "") String fatherName,
                                   @RequestParam(defaultValue = "") String motherName, @RequestParam(defaultValue = "") String mobileNumber,
                                   @RequestParam(defaultValue = "") String email, @RequestParam(defaultValue = "") String address,
                                   @RequestParam(defaultValue = "") String dateOfBirth, @RequestParam(defaultValue = "") String password,
                                   RedirectAttributes redirect) {
        long id = Long.parseLong(userId(session));
        Map<String, Object> current = attendance.student(id);
        if (current == null || name.trim().isEmpty()) {
            redirect.addFlashAttribute("error", "Student name is required.");
            return "redirect:/student/profile";
        }
        try {
            attendance.updateStudent(id, current.get("roll_number").toString(), name.trim(), fatherName.trim(), motherName.trim(),
                    mobileNumber.trim(), email.trim(), address.trim(), dateOfBirth, password);
            session.setAttribute("displayName", name.trim());
            redirect.addFlashAttribute("success", "Your profile was updated.");
        } catch (DuplicateKeyException ex) {
            redirect.addFlashAttribute("error", "Unable to update profile because the roll number is already in use.");
        } catch (IllegalArgumentException ex) {
            redirect.addFlashAttribute("error", "Enter a valid date of birth.");
        }
        return "redirect:/student/profile";
    }

    @GetMapping("/admin/teachers")
    public String teachers(Model model, HttpSession session) {
        common(model, session);
        model.addAttribute("teachers", attendance.teachers());
        return "teachers";
    }

    @GetMapping("/admin/teachers/new")
    public String newTeacher(Model model, HttpSession session) {
        common(model, session);
        model.addAttribute("teacher", new HashMap<>());
        model.addAttribute("formTitle", "Add Teacher");
        model.addAttribute("formAction", "/admin/teachers/new");
        return "teacher-form";
    }

    @PostMapping("/admin/teachers/new")
    public String createTeacher(@RequestParam String teacherId, @RequestParam String name,
                                @RequestParam String department, @RequestParam(defaultValue = "") String mobileNumber,
                                @RequestParam String password, Model model, HttpSession session) {
        String error = validateTeacher(teacherId, name, password, true);
        if (error == null) {
            try {
                attendance.addTeacher(teacherId.trim(), name.trim(), department.trim(), mobileNumber.trim(), password);
                return "redirect:/admin/teachers";
            } catch (DuplicateKeyException ex) {
                error = "That teacher ID is already in use.";
            }
        }
        common(model, session);
        model.addAttribute("error", error);
        model.addAttribute("teacher", Map.of("teacher_id", teacherId, "name", name, "dept", department, "mobile_number", mobileNumber));
        model.addAttribute("formTitle", "Add Teacher");
        model.addAttribute("formAction", "/admin/teachers/new");
        return "teacher-form";
    }

    @GetMapping("/admin/teachers/{id}/edit")
    public String editTeacher(@PathVariable String id, Model model, HttpSession session) {
        Map<String, Object> teacher = attendance.teacher(id);
        if (teacher == null) {
            return "redirect:/admin/teachers";
        }
        common(model, session);
        model.addAttribute("teacher", teacher);
        model.addAttribute("formTitle", "Edit Teacher");
        model.addAttribute("formAction", "/admin/teachers/" + id + "/edit");
        return "teacher-form";
    }

    @PostMapping("/admin/teachers/{oldId}/edit")
    public String saveTeacher(@PathVariable String oldId, @RequestParam String teacherId, @RequestParam String name,
                              @RequestParam String department, @RequestParam(defaultValue = "") String mobileNumber,
                              @RequestParam(defaultValue = "") String password, Model model, HttpSession session) {
        String error = validateTeacher(teacherId, name, password, false);
        if (error == null) {
            try {
                attendance.updateTeacher(oldId, teacherId.trim(), name.trim(), department.trim(), mobileNumber.trim(), password);
                return "redirect:/admin/teachers";
            } catch (DuplicateKeyException ex) {
                error = "That teacher ID is already in use.";
            }
        }
        common(model, session);
        model.addAttribute("error", error);
        model.addAttribute("teacher", Map.of("teacher_id", teacherId, "name", name, "dept", department, "mobile_number", mobileNumber));
        model.addAttribute("formTitle", "Edit Teacher");
        model.addAttribute("formAction", "/admin/teachers/" + oldId + "/edit");
        return "teacher-form";
    }

    @PostMapping("/admin/teachers/{id}/delete")
    public String deleteTeacher(@PathVariable String id, RedirectAttributes redirect) {
        attendance.deleteTeacher(id);
        redirect.addFlashAttribute("success", "Teacher deleted.");
        return "redirect:/admin/teachers";
    }

    @GetMapping("/students")
    public String students(@RequestParam(defaultValue = "") String search, Model model, HttpSession session) {
        common(model, session);
        model.addAttribute("students", attendance.searchStudents(search));
        model.addAttribute("search", search);
        return "students";
    }

    @GetMapping("/students/export")
    public ResponseEntity<byte[]> exportStudents(@RequestParam(defaultValue = "") String search) {
        return ResponseEntity.ok()
                .header(HttpHeaders.CONTENT_DISPOSITION,
                        ContentDisposition.attachment().filename("students.csv").build().toString())
                .contentType(new MediaType("text", "csv", StandardCharsets.UTF_8))
                .body(studentCsvExporter.export(attendance.searchStudents(search)));
    }

    @GetMapping("/students/new")
    public String newStudent(Model model, HttpSession session) {
        common(model, session);
        model.addAttribute("student", new HashMap<>());
        model.addAttribute("formTitle", "Add Student");
        model.addAttribute("formAction", "/students/new");
        return "student-form";
    }

    @PostMapping("/students/new")
    public String createStudent(@RequestParam String rollNumber, @RequestParam String name,
                                @RequestParam(defaultValue = "") String fatherName, @RequestParam(defaultValue = "") String motherName,
                                @RequestParam(defaultValue = "") String mobileNumber, @RequestParam(defaultValue = "") String email,
                                @RequestParam(defaultValue = "") String address, @RequestParam(defaultValue = "") String dateOfBirth,
                                @RequestParam String password, Model model, HttpSession session) {
        String error = validateStudent(rollNumber, name, password, true);
        if (error == null) {
            try {
                attendance.addStudent(rollNumber, name.trim(), fatherName.trim(), motherName.trim(), mobileNumber.trim(),
                        email.trim(), address.trim(), dateOfBirth, password);
                return "redirect:/students";
            } catch (DuplicateKeyException ex) {
                error = "Unable to add student. The roll number may already exist.";
            } catch (IllegalArgumentException ex) {
                error = "Enter a valid roll number or date of birth.";
            }
        }
        common(model, session);
        model.addAttribute("error", error);
        model.addAttribute("student", studentForm(rollNumber, name, fatherName, motherName, mobileNumber, email, address, dateOfBirth, null));
        model.addAttribute("formTitle", "Add Student");
        model.addAttribute("formAction", "/students/new");
        return "student-form";
    }

    @GetMapping("/students/{id}/edit")
    public String editStudent(@PathVariable long id, Model model, HttpSession session) {
        Map<String, Object> student = attendance.student(id);
        if (student == null) {
            return "redirect:/students";
        }
        common(model, session);
        model.addAttribute("student", student);
        model.addAttribute("formTitle", "Edit Student");
        model.addAttribute("formAction", "/students/" + id + "/edit");
        return "student-form";
    }

    @PostMapping("/students/{id}/edit")
    public String saveStudent(@PathVariable long id, @RequestParam String rollNumber, @RequestParam String name,
                              @RequestParam(defaultValue = "") String fatherName, @RequestParam(defaultValue = "") String motherName,
                              @RequestParam(defaultValue = "") String mobileNumber, @RequestParam(defaultValue = "") String email,
                              @RequestParam(defaultValue = "") String address, @RequestParam(defaultValue = "") String dateOfBirth,
                              @RequestParam(defaultValue = "") String password, Model model, HttpSession session) {
        String error = validateStudent(rollNumber, name, password, false);
        if (error == null) {
            try {
                attendance.updateStudent(id, rollNumber, name.trim(), fatherName.trim(), motherName.trim(), mobileNumber.trim(),
                        email.trim(), address.trim(), dateOfBirth, password);
                return "redirect:/students";
            } catch (DuplicateKeyException ex) {
                error = "The roll number is already in use.";
            } catch (IllegalArgumentException ex) {
                error = "Enter a valid roll number or date of birth.";
            }
        }
        common(model, session);
        model.addAttribute("error", error);
        model.addAttribute("student", studentForm(rollNumber, name, fatherName, motherName, mobileNumber, email, address, dateOfBirth, id));
        model.addAttribute("formTitle", "Edit Student");
        model.addAttribute("formAction", "/students/" + id + "/edit");
        return "student-form";
    }

    @PostMapping("/students/{id}/delete")
    public String deleteStudent(@PathVariable long id, RedirectAttributes redirect) {
        attendance.deleteStudent(id);
        redirect.addFlashAttribute("success", "Student deleted.");
        return "redirect:/students";
    }

    @GetMapping("/teacher/camera")
    public String camera(Model model, HttpSession session) {
        common(model, session);
        model.addAttribute("alreadyMarked", attendance.todaysTeacherAttendance(userId(session)) != null);
        return "camera";
    }

    @PostMapping("/teacher/camera")
    public String markAttendance(@RequestParam String image, HttpSession session, RedirectAttributes redirect) throws IOException {
        if (attendance.todaysTeacherAttendance(userId(session)) != null) {
            redirect.addFlashAttribute("error", "Today's attendance has already been marked.");
            return "redirect:/teacher";
        }
        byte[] photo;
        try {
            photo = decodePng(image);
        } catch (IllegalArgumentException ex) {
            redirect.addFlashAttribute("error", ex.getMessage());
            return "redirect:/teacher/camera";
        }
        Files.createDirectories(uploadDirectory);
        String filename = UUID.randomUUID() + ".png";
        Path target = uploadDirectory.resolve(filename).normalize();
        if (!target.getParent().equals(uploadDirectory)) {
            throw new IllegalArgumentException("Invalid upload path");
        }
        Files.write(target, photo);
        try {
            attendance.markTeacherAttendance(userId(session), "/uploads/" + filename);
        } catch (DuplicateKeyException ex) {
            Files.deleteIfExists(target);
            redirect.addFlashAttribute("error", "Today's attendance has already been marked.");
            return "redirect:/teacher";
        }
        redirect.addFlashAttribute("success", "Attendance marked successfully.");
        return "redirect:/teacher";
    }

    @GetMapping("/admin/time")
    public String timeSettings(Model model, HttpSession session) {
        common(model, session);
        model.addAttribute("cutoffTime", attendance.cutoffTime());
        return "time-settings";
    }

    @PostMapping("/admin/time")
    public String saveTime(@RequestParam String cutoffTime, Model model, HttpSession session) {
        try {
            if (!cutoffTime.matches("\\d{2}:\\d{2}")) {
                throw new IllegalArgumentException();
            }
            attendance.updateCutoffTime(cutoffTime);
            model.addAttribute("success", "Attendance cutoff time updated.");
        } catch (IllegalArgumentException ex) {
            model.addAttribute("error", "Enter a valid cutoff time.");
        }
        common(model, session);
        model.addAttribute("cutoffTime", attendance.cutoffTime());
        return "time-settings";
    }

    @GetMapping("/reports/teachers")
    public String teacherReport(@RequestParam(defaultValue = "") String teacher,
                                @RequestParam(defaultValue = "") String month, Model model, HttpSession session) {
        common(model, session);
        model.addAttribute("teachers", attendance.teachers());
        model.addAttribute("records", attendance.teacherReport(teacher, month));
        model.addAttribute("selectedTeacher", teacher);
        model.addAttribute("month", month);
        return "teacher-report";
    }

    @GetMapping("/reports/students")
    public String studentReport(@RequestParam(defaultValue = "") String search, @RequestParam(defaultValue = "") String month,
                                @RequestParam(defaultValue = "") String status, Model model, HttpSession session) {
        common(model, session);
        model.addAttribute("records", attendance.studentReport(search, month, status));
        model.addAttribute("search", search);
        model.addAttribute("month", month);
        model.addAttribute("status", status);
        return "student-report";
    }

    private byte[] decodePng(String image) {
        String prefix = "data:image/png;base64,";
        if (image == null || !image.startsWith(prefix) || image.length() > MAX_PHOTO_BYTES * 4L / 3 + 128) {
            throw new IllegalArgumentException("A PNG photo under 2 MB is required.");
        }
        byte[] bytes;
        try {
            bytes = Base64.getDecoder().decode(image.substring(prefix.length()));
        } catch (IllegalArgumentException ex) {
            throw new IllegalArgumentException("The photo data is invalid.", ex);
        }
        if (bytes.length < PNG_SIGNATURE.length || bytes.length > MAX_PHOTO_BYTES) {
            throw new IllegalArgumentException("A PNG photo under 2 MB is required.");
        }
        for (int i = 0; i < PNG_SIGNATURE.length; i++) {
            if (bytes[i] != PNG_SIGNATURE[i]) {
                throw new IllegalArgumentException("The uploaded image is not a valid PNG.");
            }
        }
        return bytes;
    }

    private String validateTeacher(String id, String name, String password, boolean requirePassword) {
        if (!TEACHER_ID.matcher(id.trim()).matches()) {
            return "Teacher ID must contain numbers only.";
        }
        if (name.trim().isEmpty() || name.matches(".*\\d.*")) {
            return "Enter a teacher name without numbers.";
        }
        if ((requirePassword || !password.isBlank()) && !TEACHER_PASSWORD_SYMBOL.matcher(password).find()) {
            return "Password must contain at least one special character.";
        }
        return null;
    }

    private String validateStudent(String rollNumber, String name, String password, boolean requirePassword) {
        if (!rollNumber.trim().matches("\\d+")) {
            return "Roll number must contain numbers only.";
        }
        if (name.trim().isEmpty()) {
            return "Student name is required.";
        }
        if (requirePassword && password.isBlank()) {
            return "Password is required.";
        }
        return null;
    }

    private Map<String, Object> studentForm(String rollNumber, String name, String father, String mother, String mobile,
                                            String email, String address, String birthDate, Long id) {
        Map<String, Object> values = new HashMap<>();
        values.put("roll_number", rollNumber);
        values.put("name", name);
        values.put("father_name", father);
        values.put("mother_name", mother);
        values.put("mobile_number", mobile);
        values.put("email_id", email);
        values.put("address", address);
        values.put("date_of_birth", birthDate);
        values.put("student_id", id);
        return values;
    }

    private void common(Model model, HttpSession session) {
        model.addAttribute("role", session.getAttribute("role"));
        model.addAttribute("displayName", session.getAttribute("displayName"));
    }

    private void addLoginDetails(String role, Model model) {
        model.addAttribute("role", role);
        model.addAttribute("identifierLabel", role.equals("admin") ? "Admin username"
                : role.equals("teacher") ? "Teacher ID or Mobile Number" : "Mobile Number or Email Address");
    }

    private String userId(HttpSession session) {
        return session.getAttribute("userId").toString();
    }

    private boolean validRole(String role) {
        return List.of("admin", "teacher", "student").contains(role);
    }
}
