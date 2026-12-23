package com.snscollege.attendance;

import java.nio.file.Path;
import org.springframework.beans.factory.annotation.Value;
import org.springframework.boot.ApplicationRunner;
import org.springframework.context.annotation.Bean;
import org.springframework.context.annotation.Configuration;
import org.springframework.jdbc.core.JdbcTemplate;
import org.springframework.web.servlet.config.annotation.InterceptorRegistry;
import org.springframework.web.servlet.config.annotation.ResourceHandlerRegistry;
import org.springframework.web.servlet.config.annotation.WebMvcConfigurer;

@Configuration
public class WebConfiguration implements WebMvcConfigurer {
    private final Path uploadDirectory;
    private final AuthorizationInterceptor authorizationInterceptor;

    public WebConfiguration(
            @Value("${app.upload-dir:./uploads}") String uploadDirectory,
            AuthorizationInterceptor authorizationInterceptor) {
        this.uploadDirectory = Path.of(uploadDirectory).toAbsolutePath().normalize();
        this.authorizationInterceptor = authorizationInterceptor;
    }

    @Override
    public void addInterceptors(InterceptorRegistry registry) {
        registry.addInterceptor(authorizationInterceptor);
    }

    @Override
    public void addResourceHandlers(ResourceHandlerRegistry registry) {
        registry.addResourceHandler("/uploads/**")
                .addResourceLocations(uploadDirectory.toUri().toString());
    }

    @Bean
    ApplicationRunner initialAdmin(JdbcTemplate jdbc, PasswordHasher passwords,
                                   @Value("${app.admin.username:}") String username,
                                   @Value("${app.admin.password:}") String password) {
        return args -> {
            if (username.isBlank() || password.isBlank()) {
                return;
            }
            Integer count = jdbc.queryForObject("SELECT COUNT(*) FROM admin WHERE username = ?", Integer.class, username);
            if (count == null || count == 0) {
                jdbc.update("INSERT INTO admin (username, password) VALUES (?, ?)", username, passwords.hash(password));
            }
        };
    }
}
