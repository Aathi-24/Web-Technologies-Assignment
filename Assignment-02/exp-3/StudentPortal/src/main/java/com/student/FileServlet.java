package com.student;

import java.io.IOException;
import java.io.InputStream;
import java.io.OutputStream;
import java.nio.file.Files;
import java.nio.file.Path;
import java.nio.file.Paths;
import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import jakarta.servlet.ServletException;
import jakarta.servlet.annotation.WebServlet;
import jakarta.servlet.http.HttpServlet;
import jakarta.servlet.http.HttpServletRequest;
import jakarta.servlet.http.HttpServletResponse;
import jakarta.servlet.http.HttpSession;

@WebServlet("/file")
public class FileServlet extends HttpServlet {
    // Keep files outside the public web application folder.
    private static final Path UPLOAD_DIR =
            Paths.get(System.getProperty("user.home"), "student-uploads")
                 .toAbsolutePath().normalize();

    @Override
    protected void doGet(HttpServletRequest request, HttpServletResponse response)
            throws ServletException, IOException {
        HttpSession session = request.getSession(false);
        if (session == null || session.getAttribute("username") == null) {
            response.sendError(HttpServletResponse.SC_UNAUTHORIZED,
                    "Please log in to view files.");
            return;
        }

        int id;
        try {
            id = Integer.parseInt(request.getParameter("id"));
        } catch (Exception ex) {
            response.sendError(HttpServletResponse.SC_BAD_REQUEST);
            return;
        }

        String type = request.getParameter("type");
        if (!"image".equals(type) && !"document".equals(type)) {
            response.sendError(HttpServletResponse.SC_BAD_REQUEST);
            return;
        }

        String column = "image".equals(type) ? "image_path" : "document_path";
        String sql = "SELECT " + column + " FROM students WHERE id=?";

        try (Connection con = DBConnection.getConnection();
             PreparedStatement ps = con.prepareStatement(sql)) {
            ps.setInt(1, id);

            try (ResultSet rs = ps.executeQuery()) {
                if (!rs.next()) {
                    response.sendError(HttpServletResponse.SC_NOT_FOUND);
                    return;
                }

                String filename = rs.getString(1);
                if (filename == null || filename.isBlank()) {
                    response.sendError(HttpServletResponse.SC_NOT_FOUND);
                    return;
                }

                // The database must store filenames only, not arbitrary paths.
                Path file = UPLOAD_DIR.resolve(filename).normalize();
                if (!file.startsWith(UPLOAD_DIR) || !Files.isRegularFile(file)) {
                    response.sendError(HttpServletResponse.SC_NOT_FOUND);
                    return;
                }

                String contentType = Files.probeContentType(file);
                if (contentType == null ||
                        ("image".equals(type) && !contentType.startsWith("image/")) ||
                        ("document".equals(type) &&
                         !"application/pdf".equals(contentType))) {
                    response.sendError(HttpServletResponse.SC_UNSUPPORTED_MEDIA_TYPE);
                    return;
                }

                response.setContentType(contentType);
                response.setHeader("X-Content-Type-Options", "nosniff");
                if ("document".equals(type)) {
                    response.setHeader("Content-Disposition",
                            "attachment; filename=\"student-document.pdf\"");
                }

                try (InputStream in = Files.newInputStream(file);
                     OutputStream out = response.getOutputStream()) {
                    in.transferTo(out);
                }
            }
        } catch (Exception e) {
            if (!response.isCommitted()) {
                throw new ServletException("Unable to stream the requested file.", e);
            }
        }
    }
}
