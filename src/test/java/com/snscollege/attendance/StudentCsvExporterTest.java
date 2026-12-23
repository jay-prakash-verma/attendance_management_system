package com.snscollege.attendance;

import static org.junit.jupiter.api.Assertions.assertEquals;
import java.nio.charset.StandardCharsets;
import java.util.List;
import java.util.Map;
import org.junit.jupiter.api.Test;

class StudentCsvExporterTest {
    private final StudentCsvExporter exporter = new StudentCsvExporter();

    @Test
    void escapesCsvContentAndProtectsSpreadsheetFormulas() {
        String csv = new String(exporter.export(List.of(Map.of(
                "student_id", 12,
                "roll_number", 4,
                "name", "  =2+2",
                "mobile_number", "123",
                "email_id", "person,one@example.com"))), StandardCharsets.UTF_8);

        assertEquals("\"ID\",\"Roll Number\",\"Name\",\"Mobile\",\"Email\"\r\n"
                + "\"12\",\"4\",\"'  =2+2\",\"123\",\"person,one@example.com\"\r\n", csv);
    }

    @Test
    void writesHeaderWhenThereAreNoStudents() {
        String csv = new String(exporter.export(List.of()), StandardCharsets.UTF_8);

        assertEquals("\"ID\",\"Roll Number\",\"Name\",\"Mobile\",\"Email\"\r\n", csv);
    }
}
