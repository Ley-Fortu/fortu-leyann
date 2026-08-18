<?php
class StudentMiddleware {
    public function handle() {
        // Check kung may session access
        if (!isset($_SESSION['student_access']) || $_SESSION['student_access'] !== true) {
            // Kung wala, balik sa Home
            header("Location: " . site_url('student'));
            exit;
        }
        // Kung meron, tuloy lang
        return true;
    }
}
