package com.snscollege.attendance;

import java.nio.charset.StandardCharsets;
import java.util.List;
import java.util.Map;
import org.springframework.stereotype.Component;

@Component
public class StudentCsvExporter {
    private static final String[] COLUMNS = {"student_id", "roll_number", "name", "mobile_number", "email_id"};
    private static final String[] HEADERS = {"ID", "Roll Number", "Name", "Mobile", "Email"};

    public byte[] export(List<Map<String, Object>> students) {
        StringBuilder csv = new StringBuilder();
        appendRow(csv, HEADERS);
        for (Map<String, Object> student : students) {
            String[] values = new String[COLUMNS.length];
            for (int i = 0; i < COLUMNS.length; i++) {
                values[i] = student.get(COLUMNS[i]) == null ? "" : student.get(COLUMNS[i]).toString();
            }
            appendRow(csv, values);
        }
        return csv.toString().getBytes(StandardCharsets.UTF_8);
    }

    private void appendRow(StringBuilder csv, String[] values) {
        for (int i = 0; i < values.length; i++) {
            if (i > 0) {
                csv.append(',');
            }
            csv.append(escape(values[i]));
        }
        csv.append("\r\n");
    }

    private String escape(String value) {
        int firstNonWhitespace = 0;
        while (firstNonWhitespace < value.length() && value.charAt(firstNonWhitespace) <= ' ') {
            firstNonWhitespace++;
        }
        if (firstNonWhitespace < value.length() && "=+-@".indexOf(value.charAt(firstNonWhitespace)) >= 0) {
            value = "'" + value;
        }
        return "\"" + value.replace("\"", "\"\"") + "\"";
    }
}
