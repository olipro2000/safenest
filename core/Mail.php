<?php
/**
 * Mail Helper Class
 * 
 * Simple wrapper for PHP's mail function or SMTP
 */
class Mail {
    /**
     * Send email
     * 
     * @param string $to Recipient
     * @param string $subject Subject
     * @param string $message Message body (HTML)
     * @param array $headers Additional headers
     * @return bool
     */
    public static function send($to, $subject, $message, $headers = []) {
        $fromName = getenv('MAIL_FROM_NAME') ?: 'Safe Nest Family';
        $fromEmail = getenv('MAIL_FROM_ADDRESS') ?: 'no-reply@safenestfamily.org';
        
        $defaultHeaders = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . $fromName . ' <' . $fromEmail . '>',
            'Reply-To: ' . $fromEmail,
            'X-Mailer: PHP/' . phpversion()
        ];
        
        $allHeaders = array_merge($defaultHeaders, $headers);
        $headerString = implode("\r\n", $allHeaders);
        
        // In production, you'd use PHPMailer or a service like Mailgun.
        // For shared hosting compatibility, we use mail() if SMTP isn't configured.
        
        if (getenv('APP_ENV') === 'production') {
            return mail($to, $subject, $message, $headerString);
        } else {
            // Log for development
            logMessage("Email to {$to}: {$subject}\nContent: {$message}", 'MAIL');
            return true;
        }
    }
    
    /**
     * Send contact form notification
     */
    public static function sendContactNotification($data) {
        $adminEmail = getenv('ADMIN_EMAIL') ?: 'admin@safenestfamily.org';
        $subject = "New Contact Website: " . $data['subject'];
        
        $message = "
            <html>
            <head><title>New Contact Request</title></head>
            <body>
                <h2>New Contact Request</h2>
                <p><strong>Name:</strong> {$data['name']}</p>
                <p><strong>Email:</strong> {$data['email']}</p>
                <p><strong>Subject:</strong> {$data['subject']}</p>
                <p><strong>Message:</strong><br>" . nl2br($data['message']) . "</p>
                <hr>
                <p>Sent from Safe Nest Family Platform</p>
            </body>
            </html>
        ";
        
        return self::send($adminEmail, $subject, $message);
    }
}
