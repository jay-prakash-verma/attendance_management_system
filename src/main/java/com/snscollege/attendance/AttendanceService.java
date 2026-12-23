package com.snscollege.attendance;

import java.sql.Date;
import java.sql.Time;
import java.time.LocalDate;
import java.time.LocalTime;
import java.util.ArrayList;
import java.util.List;
import java.util.Map;
import org.springframework.jdbc.core.JdbcTemplate;
import org.springframework.stereotype.Service;
import org.springframework.transaction.annotation.Transactional;

@Service
public class AttendanceService {
    private final JdbcTemplate jdbc;
    private final PasswordHasher passwords;

    public AttendanceService(JdbcTemplate jdbc, PasswordHasher passwords) {
        this.jdbc = jdbc;
        this.passwords = passwords;
    }

    public Map<String, Object> authenticate(String role, String identifier, String password) {
        String sql;
        String idColumn;
        String nameColumn;
        switch (role) {
            case "admin" -> {
                sql = "SELECT username AS login_id, username AS display_name, password FROM admin WHERE username = ?";
                idColumn = "login_id";
                nameColumn = "display_name";
            }
            case "teacher" -> {
                sql = "SELECT teacher_id AS login_id, name AS display_name, password FROM teachers "
                        + "WHERE teacher_id = ? OR mobile_number = ?";
                idColumn = "login_id";
                nameColumn = "display_name";
            }
            case "student" -> {
                sql = "SELECT CAST(student_id AS CHAR(100)) AS login_id, name AS display_name, password FROM student "
                        + "WHERE CAST(student_id AS CHAR(100)) = ? OR mobile_number = ? OR LOWER(email_id) = LOWER(?)";
                idColumn = "login_id";
                nameColumn = "display_name";
            }
            default -> {
                return null;
            }
        }
        List<Map<String, Object>> rows = role.equals("teacher")
                ? jdbc.queryForList(sql, identifier, identifier)
                : role.equals("student")
                        ? jdbc.queryForList(sql, identifier, identifier, identifier)
                        : jdbc.queryForList(sql, identifier);
        if (rows.size() != 1) {
            return null;
        }
        Map<String, Object> row = rows.get(0);
        String stored = (String) row.get("password");
        if (!passwords.matches(password, stored)) {
            return null;
        }
        if (!passwords.isHashed(stored)) {
            Object updateIdentifier = role.equals("teacher") ? row.get(idColumn) : identifier;
            jdbc.update("UPDATE " + (role.equals("admin") ? "admin" : role.equals("teacher") ? "teachers" : "student")
                    + " SET password = ? WHERE " + (role.equals("admin") ? "username" : role.equals("teacher") ? "teacher_id" : "student_id") + " = ?",
                    passwords.hash(password), updateIdentifier);
        }
        return Map.of("id", row.get(idColumn).toString(), "name", row.get(nameColumn).toString());
    }

    public Map<String, Object> adminSummary() {
        LocalDate today = LocalDate.now(java.time.ZoneId.of("Asia/Kolkata"));
        return Map.of(
                "teachers", scalar("SELECT COUNT(*) FROM teachers"),
                "students", scalar("SELECT COUNT(*) FROM student"),
                "present", scalar("SELECT COUNT(*) FROM attendance WHERE date = ? AND status = 'Present'", Date.valueOf(today)),
                "absent", scalar("SELECT COUNT(*) FROM attendance WHERE date = ? AND status = 'Absent'", Date.valueOf(today)));
    }

    public List<Map<String, Object>> teachers() {
        return jdbc.queryForList("SELECT id, teacher_id, name, dept, mobile_number FROM teachers ORDER BY name");
    }

    public List<Map<String, Object>> searchStudents(String search) {
        String sql = "SELECT student_id, roll_number, name, father_name, mother_name, mobile_number, email_id, address, date_of_birth FROM student";
        if (search.isBlank()) {
            return jdbc.queryForList(sql + " ORDER BY student_id DESC");
        }
        String term = "%" + search.trim() + "%";
        return jdbc.queryForList(sql + " WHERE CAST(student_id AS CHAR) LIKE ? OR CAST(roll_number AS CHAR) LIKE ? OR name LIKE ? ORDER BY student_id DESC",
                term, term, term);
    }

    public Map<String, Object> teacher(String id) {
        List<Map<String, Object>> rows = jdbc.queryForList(
                "SELECT id, teacher_id, name, dept, mobile_number FROM teachers WHERE teacher_id = ?", id);
        return rows.isEmpty() ? null : rows.get(0);
    }

    public Map<String, Object> student(long id) {
        List<Map<String, Object>> rows = jdbc.queryForList(
                "SELECT student_id, roll_number, name, father_name, mother_name, mobile_number, email_id, address, date_of_birth "
                        + "FROM student WHERE student_id = ?", id);
        return rows.isEmpty() ? null : rows.get(0);
    }

    public void addTeacher(String id, String name, String department, String mobile, String password) {
        jdbc.update("INSERT INTO teachers (teacher_id, name, dept, mobile_number, password) VALUES (?, ?, ?, ?, ?)",
                id, name, department, mobile, passwords.hash(password));
    }

    public void updateTeacher(String oldId, String id, String name, String department, String mobile, String password) {
        if (password.isBlank()) {
            jdbc.update("UPDATE teachers SET teacher_id = ?, name = ?, dept = ?, mobile_number = ? WHERE teacher_id = ?",
                    id, name, department, mobile, oldId);
        } else {
            jdbc.update("UPDATE teachers SET teacher_id = ?, name = ?, dept = ?, mobile_number = ?, password = ? WHERE teacher_id = ?",
                    id, name, department, mobile, passwords.hash(password), oldId);
        }
    }

    @Transactional
    public void deleteTeacher(String id) {
        jdbc.update("DELETE FROM attendance WHERE teacher_id = ?", id);
        jdbc.update("DELETE FROM teachers WHERE teacher_id = ?", id);
    }

    public void addStudent(String rollNumber, String name, String father, String mother, String mobile,
                           String email, String address, String birthDate, String password) {
        jdbc.update("INSERT INTO student (roll_number, name, father_name, mother_name, password, mobile_number, email_id, address, date_of_birth) "
                        + "VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                Integer.parseInt(rollNumber), name, father, mother, passwords.hash(password), blankToNull(mobile),
                blankToNull(email), blankToNull(address), parseDate(birthDate));
    }

    public void updateStudent(long id, String rollNumber, String name, String father, String mother, String mobile,
                              String email, String address, String birthDate, String password) {
        if (password.isBlank()) {
            jdbc.update("UPDATE student SET roll_number = ?, name = ?, father_name = ?, mother_name = ?, mobile_number = ?, "
                            + "email_id = ?, address = ?, date_of_birth = ? WHERE student_id = ?",
                    Integer.parseInt(rollNumber), name, father, mother, blankToNull(mobile), blankToNull(email),
                    blankToNull(address), parseDate(birthDate), id);
        } else {
            jdbc.update("UPDATE student SET roll_number = ?, name = ?, father_name = ?, mother_name = ?, mobile_number = ?, "
                            + "email_id = ?, address = ?, date_of_birth = ?, password = ? WHERE student_id = ?",
                    Integer.parseInt(rollNumber), name, father, mother, blankToNull(mobile), blankToNull(email),
                    blankToNull(address), parseDate(birthDate), passwords.hash(password), id);
        }
    }

    @Transactional
    public void deleteStudent(long id) {
        jdbc.update("DELETE FROM student_attendance WHERE student_id = ?", id);
        jdbc.update("DELETE FROM student WHERE student_id = ?", id);
    }

    public List<Map<String, Object>> teacherAttendance(String teacherId) {
        return jdbc.queryForList("SELECT date, time, status, photo FROM attendance WHERE teacher_id = ? ORDER BY date DESC", teacherId);
    }

    public Map<String, Object> todaysTeacherAttendance(String teacherId) {
        List<Map<String, Object>> rows = jdbc.queryForList(
                "SELECT status, time, photo FROM attendance WHERE teacher_id = ? AND date = ?",
                teacherId, Date.valueOf(LocalDate.now(java.time.ZoneId.of("Asia/Kolkata"))));
        return rows.isEmpty() ? null : rows.get(0);
    }

    public void markTeacherAttendance(String teacherId, String photo) {
        jdbc.update("INSERT INTO attendance (teacher_id, date, time, status, photo) VALUES (?, ?, ?, 'Present', ?)",
                teacherId, Date.valueOf(LocalDate.now(java.time.ZoneId.of("Asia/Kolkata"))),
                Time.valueOf(LocalTime.now(java.time.ZoneId.of("Asia/Kolkata"))), photo);
    }

    public String cutoffTime() {
        List<String> rows = jdbc.query("SELECT cutoff_time FROM teacher_attendance_time WHERE id = 1",
                (rs, rowNum) -> rs.getTime(1).toLocalTime().toString());
        return rows.isEmpty() ? "17:00" : rows.get(0);
    }

    public void updateCutoffTime(String value) {
        int updated = jdbc.update("UPDATE teacher_attendance_time SET cutoff_time = ? WHERE id = 1", Time.valueOf(value + ":00"));
        if (updated == 0) {
            jdbc.update("INSERT INTO teacher_attendance_time (id, cutoff_time) VALUES (1, ?)", Time.valueOf(value + ":00"));
        }
    }

    public Map<String, Object> studentSummary(long studentId) {
        LocalDate today = LocalDate.now(java.time.ZoneId.of("Asia/Kolkata"));
        LocalDate start = today.withDayOfMonth(1);
        LocalDate end = start.plusMonths(1);
        List<Map<String, Object>> todayRows = jdbc.queryForList(
                "SELECT status FROM student_attendance WHERE student_id = ? AND attendance_date = ?", studentId, Date.valueOf(today));
        Map<String, Object> stats = jdbc.queryForMap("SELECT COUNT(*) AS total_days, "
                        + "SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) AS present_days, "
                        + "SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) AS absent_days "
                        + "FROM student_attendance WHERE student_id = ? AND attendance_date >= ? AND attendance_date < ?",
                studentId, Date.valueOf(start), Date.valueOf(end));
        int total = number(stats.get("total_days"));
        int present = number(stats.get("present_days"));
        int absent = number(stats.get("absent_days"));
        return Map.of("today", todayRows.isEmpty() ? "Absent" : todayRows.get(0).get("status"),
                "total", total, "present", present, "absent", absent,
                "percent", total == 0 ? 0 : Math.round(present * 100.0f / total));
    }

    public List<Map<String, Object>> studentAttendance(long studentId) {
        return jdbc.queryForList("SELECT attendance_date, status, remarks FROM student_attendance "
                + "WHERE student_id = ? ORDER BY attendance_date DESC LIMIT 50", studentId);
    }

    public List<Map<String, Object>> teacherReport(String teacher, String month) {
        StringBuilder sql = new StringBuilder("SELECT a.date, a.time, a.status, a.photo, t.name "
                + "FROM attendance a JOIN teachers t ON a.teacher_id = t.teacher_id WHERE 1 = 1");
        List<Object> args = new ArrayList<>();
        if (!teacher.isBlank()) {
            sql.append(" AND t.teacher_id = ?");
            args.add(teacher);
        }
        appendMonth(sql, args, "a.date", month);
        sql.append(" ORDER BY a.date DESC");
        return jdbc.queryForList(sql.toString(), args.toArray());
    }

    public List<Map<String, Object>> studentReport(String search, String month, String status) {
        StringBuilder sql = new StringBuilder("SELECT s.student_id, s.roll_number, s.name, a.attendance_date, a.status, a.remarks "
                + "FROM student s LEFT JOIN student_attendance a ON s.student_id = a.student_id WHERE 1 = 1");
        List<Object> args = new ArrayList<>();
        if (!search.isBlank()) {
            String term = "%" + search.trim() + "%";
            sql.append(" AND (s.name LIKE ? OR CAST(s.roll_number AS CHAR) LIKE ? OR CAST(s.student_id AS CHAR) LIKE ?)");
            args.add(term);
            args.add(term);
            args.add(term);
        }
        appendMonth(sql, args, "a.attendance_date", month);
        if (!status.isBlank()) {
            sql.append(" AND a.status = ?");
            args.add(status);
        }
        sql.append(" ORDER BY a.attendance_date DESC, s.student_id DESC");
        return jdbc.queryForList(sql.toString(), args.toArray());
    }

    private void appendMonth(StringBuilder sql, List<Object> args, String column, String month) {
        if (month.matches("\\d{4}-\\d{2}")) {
            LocalDate start = LocalDate.parse(month + "-01");
            sql.append(" AND ").append(column).append(" >= ? AND ").append(column).append(" < ?");
            args.add(Date.valueOf(start));
            args.add(Date.valueOf(start.plusMonths(1)));
        }
    }

    private int scalar(String sql, Object... args) {
        Integer value = jdbc.queryForObject(sql, Integer.class, args);
        return value == null ? 0 : value;
    }

    private int number(Object value) {
        return value == null ? 0 : ((Number) value).intValue();
    }

    private Object parseDate(String value) {
        return value == null || value.isBlank() ? null : Date.valueOf(value);
    }

    private String blankToNull(String value) {
        return value == null || value.isBlank() ? null : value;
    }
}
