package com.snscollege.attendance;

import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import org.springframework.stereotype.Component;
import org.springframework.web.servlet.HandlerInterceptor;

@Component
public class AuthorizationInterceptor implements HandlerInterceptor {
    @Override
    public boolean preHandle(HttpServletRequest request, HttpServletResponse response, Object handler) throws Exception {
        String path = request.getRequestURI();
        String requiredRole = requiredRole(path);
        if (requiredRole == null) {
            return true;
        }
        Object role = request.getSession(false) == null ? null : request.getSession(false).getAttribute("role");
        boolean allowed = requiredRole.equals("staff")
                ? "teacher".equals(role) || "admin".equals(role)
                : requiredRole.equals(role);
        if (allowed) {
            return true;
        }
        String loginRole = "staff".equals(requiredRole) ? "admin" : requiredRole;
        response.sendRedirect(request.getContextPath() + "/login/" + loginRole);
        return false;
    }

    private String requiredRole(String path) {
        if (path.startsWith("/admin/") || path.equals("/admin")) {
            return "admin";
        }
        if (path.startsWith("/teacher/") || path.equals("/teacher")) {
            return "teacher";
        }
        if (path.startsWith("/student/") || path.equals("/student")) {
            return "student";
        }
        if (path.equals("/students") || path.startsWith("/students/") || path.equals("/reports/students")) {
            return "staff";
        }
        if (path.equals("/reports/teachers")) {
            return "admin";
        }
        return null;
    }
}
