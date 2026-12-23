package com.snscollege.attendance;

import static org.hamcrest.Matchers.containsString;
import static org.hamcrest.Matchers.not;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.get;
import static org.springframework.test.web.servlet.request.MockMvcRequestBuilders.post;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.content;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.redirectedUrl;
import static org.springframework.test.web.servlet.result.MockMvcResultMatchers.status;
import org.junit.jupiter.api.BeforeEach;
import org.junit.jupiter.api.Test;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.autoconfigure.web.servlet.AutoConfigureMockMvc;
import org.springframework.boot.test.context.SpringBootTest;
import org.springframework.jdbc.core.JdbcTemplate;
import org.springframework.mock.web.MockHttpSession;
import org.springframework.test.web.servlet.MockMvc;
import org.springframework.test.web.servlet.MvcResult;

@SpringBootTest(properties = {
        "spring.datasource.url=jdbc:h2:mem:attendance-test;MODE=MySQL;DATABASE_TO_LOWER=TRUE;DB_CLOSE_DELAY=-1",
        "app.admin.username=test-admin",
        "app.admin.password=Test-Admin!123",
        "app.upload-dir=target/test-uploads"
})
@AutoConfigureMockMvc
class PortalSmokeTest {
    @Autowired
    private MockMvc mvc;

    @Autowired
    private JdbcTemplate jdbc;

    @BeforeEach
    void clearRecords() {
        jdbc.update("DELETE FROM attendance");
        jdbc.update("DELETE FROM teachers");
        jdbc.update("DELETE FROM student_attendance");
        jdbc.update("DELETE FROM student");
    }

    @Test
    void loginPageDoesNotExposeProtectedNavigationAndProtectedPageRedirects() throws Exception {
        mvc.perform(get("/login/admin"))
                .andExpect(status().isOk())
                .andExpect(content().string(containsString("data-theme-toggle")))
                .andExpect(content().string(containsString("/css/style.css")))
                .andExpect(content().string(containsString("/css/portal.css")))
                .andExpect(content().string(not(containsString("Teacher report"))));

        mvc.perform(get("/css/style.css"))
                .andExpect(status().isOk())
                .andExpect(content().string(containsString(":root")));
        mvc.perform(get("/css/portal.css"))
                .andExpect(status().isOk())
                .andExpect(content().string(containsString(".login-card form")));

        mvc.perform(get("/login/teacher"))
                .andExpect(status().isOk())
                .andExpect(content().string(containsString("Teacher ID or Mobile Number")))
                .andExpect(content().string(containsString("registered mobile number")));

        mvc.perform(get("/login/student"))
                .andExpect(status().isOk())
                .andExpect(content().string(containsString("Mobile Number or Email Address")))
                .andExpect(content().string(containsString("registered mobile number or email address")));

        mvc.perform(get("/js/theme.js"))
                .andExpect(status().isOk())
                .andExpect(content().string(containsString("attendance-theme")));

        mvc.perform(get("/admin"))
                .andExpect(status().is3xxRedirection())
                .andExpect(redirectedUrl("/login/admin"));
    }

    @Test
    void studentExportRequiresStaffAndHonorsSearch() throws Exception {
        mvc.perform(get("/students/export"))
                .andExpect(status().is3xxRedirection())
                .andExpect(redirectedUrl("/login/admin"));

        jdbc.update("INSERT INTO student (roll_number, name, password) VALUES (101, 'Deora Student', 'test')");
        jdbc.update("INSERT INTO student (roll_number, name, password) VALUES (102, 'Other Student', 'test')");
        MvcResult login = mvc.perform(post("/login/admin")
                        .param("identifier", "test-admin")
                        .param("password", "Test-Admin!123"))
                .andExpect(status().is3xxRedirection())
                .andReturn();
        MockHttpSession session = (MockHttpSession) login.getRequest().getSession(false);

        mvc.perform(get("/students/export").param("search", "Deora").session(session))
                .andExpect(status().isOk())
                .andExpect(content().contentType("text/csv;charset=UTF-8"))
                .andExpect(content().string(containsString("\"Deora Student\"")))
                .andExpect(content().string(not(containsString("Other Student"))));
    }

    @Test
    void administratorCanOpenFormsAndCreateTeacherAndStudent() throws Exception {
        MvcResult login = mvc.perform(post("/login/admin")
                        .param("identifier", "test-admin")
                        .param("password", "Test-Admin!123"))
                .andExpect(status().is3xxRedirection())
                .andReturn();
        MockHttpSession session = (MockHttpSession) login.getRequest().getSession(false);

        mvc.perform(get("/admin/teachers/new").session(session))
                .andExpect(status().isOk())
                .andExpect(content().string(containsString("Add Teacher")));
        mvc.perform(get("/students/new").session(session))
                .andExpect(status().isOk())
                .andExpect(content().string(containsString("Add Student")));

        mvc.perform(post("/admin/teachers/new").session(session)
                        .param("teacherId", "67890").param("name", "Taylor Teacher")
                        .param("department", "Science").param("mobileNumber", "1234567890")
                        .param("password", "Teacher!123"))
                .andExpect(status().is3xxRedirection());
        mvc.perform(post("/students/new").session(session)
                        .param("rollNumber", "987").param("name", "Sam Student")
                        .param("mobileNumber", "9876543210").param("email", "sam@example.edu")
                        .param("password", "Student!123"))
                .andExpect(status().is3xxRedirection());

        org.junit.jupiter.api.Assertions.assertEquals(1, jdbc.queryForObject(
                "SELECT COUNT(*) FROM teachers WHERE teacher_id = '67890'", Integer.class));
        org.junit.jupiter.api.Assertions.assertEquals(1, jdbc.queryForObject(
                "SELECT COUNT(*) FROM student WHERE roll_number = 987", Integer.class));

        MvcResult teacherLogin = mvc.perform(post("/login/teacher")
                        .param("identifier", "67890").param("password", "Teacher!123"))
                .andExpect(status().is3xxRedirection())
                .andReturn();
        MockHttpSession teacherSession = (MockHttpSession) teacherLogin.getRequest().getSession(false);
        mvc.perform(post("/login/teacher")
                        .param("identifier", "1234567890").param("password", "Teacher!123"))
                .andExpect(status().is3xxRedirection())
                .andExpect(redirectedUrl("/teacher"));
        mvc.perform(get("/teacher").session(teacherSession))
                .andExpect(status().isOk())
                .andExpect(content().string(containsString("Teacher Dashboard")));
        mvc.perform(post("/teacher/camera").session(teacherSession).param("image", "invalid"))
                .andExpect(status().is3xxRedirection())
                .andExpect(redirectedUrl("/teacher/camera"));
        mvc.perform(post("/teacher/camera").session(teacherSession)
                        .param("image", "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/VKcAAAAASUVORK5CYII="))
                .andExpect(status().is3xxRedirection())
                .andExpect(redirectedUrl("/teacher"));
        org.junit.jupiter.api.Assertions.assertEquals(1, jdbc.queryForObject(
                "SELECT COUNT(*) FROM attendance WHERE teacher_id = '67890'", Integer.class));

        String studentId = jdbc.queryForObject("SELECT CAST(student_id AS CHAR) FROM student WHERE roll_number = 987", String.class);
        MvcResult studentLogin = mvc.perform(post("/login/student")
                        .param("identifier", studentId).param("password", "Student!123"))
                .andExpect(status().is3xxRedirection())
                .andReturn();
        mvc.perform(post("/login/student")
                        .param("identifier", "9876543210").param("password", "Student!123"))
                .andExpect(status().is3xxRedirection())
                .andExpect(redirectedUrl("/student"));
        mvc.perform(post("/login/student")
                        .param("identifier", "SAM@EXAMPLE.EDU").param("password", "Student!123"))
                .andExpect(status().is3xxRedirection())
                .andExpect(redirectedUrl("/student"));
        MockHttpSession studentSession = (MockHttpSession) studentLogin.getRequest().getSession(false);
        mvc.perform(get("/student").session(studentSession))
                .andExpect(status().isOk())
                .andExpect(content().string(containsString("Student Attendance Dashboard")))
                .andExpect(content().string(containsString("Sam Student")))
                .andExpect(content().string(containsString(studentId)))
                .andExpect(content().string(containsString("View details")));
    }
}
