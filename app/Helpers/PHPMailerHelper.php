<?php

namespace App\Helpers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * PHPMailer Helper Class
 * 
 * This helper provides a simple wrapper around PHPMailer for sending emails
 * via Gmail SMTP. You can use this if you need backup notification sending
 * directly from Laravel, independent of Laravel's mail system.
 * 
 * Setup:
 * 1. Install PHPMailer: composer require phpmailer/phpmailer
 * 2. Add to .env file:
 *    GMAIL_SMTP_HOST=smtp.gmail.com
 *    GMAIL_SMTP_PORT=587
 *    GMAIL_SMTP_USERNAME=your-email@gmail.com
 *    GMAIL_SMTP_PASSWORD=your-app-password (use App Password, not regular password)
 */
class PHPMailerHelper
{
    private PHPMailer $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
    }

    /**
     * Configure PHPMailer with Gmail SMTP settings
     */
    public function configureGmailSmtp(): self
    {
        try {
            // Server settings
            $this->mailer->isSMTP();
            $this->mailer->Host = config('services.gmail.host', 'smtp.gmail.com');
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = config('services.gmail.username');
            $this->mailer->Password = config('services.gmail.password');
            $this->mailer->SMTPSecure = config('services.gmail.encryption', 'tls');
            $this->mailer->Port = config('services.gmail.port', 587);

            // Set charset
            $this->mailer->CharSet = 'UTF-8';

            return $this;
        } catch (Exception $e) {
            throw new Exception("Failed to configure Gmail SMTP: " . $e->getMessage());
        }
    }

    /**
     * Set sender information
     */
    public function setFrom(string $email, string $name = ''): self
    {
        try {
            $this->mailer->setFrom($email, $name);
            return $this;
        } catch (Exception $e) {
            throw new Exception("Failed to set from address: " . $e->getMessage());
        }
    }

    /**
     * Add recipient
     */
    public function addTo(string $email, string $name = ''): self
    {
        try {
            $this->mailer->addAddress($email, $name);
            return $this;
        } catch (Exception $e) {
            throw new Exception("Failed to add recipient: " . $e->getMessage());
        }
    }

    /**
     * Add CC recipient
     */
    public function addCC(string $email, string $name = ''): self
    {
        try {
            $this->mailer->addCC($email, $name);
            return $this;
        } catch (Exception $e) {
            throw new Exception("Failed to add CC: " . $e->getMessage());
        }
    }

    /**
     * Add BCC recipient
     */
    public function addBCC(string $email, string $name = ''): self
    {
        try {
            $this->mailer->addBCC($email, $name);
            return $this;
        } catch (Exception $e) {
            throw new Exception("Failed to add BCC: " . $e->getMessage());
        }
    }

    /**
     * Set email subject
     */
    public function setSubject(string $subject): self
    {
        $this->mailer->Subject = $subject;
        return $this;
    }

    /**
     * Set HTML body
     */
    public function setHtmlBody(string $html): self
    {
        $this->mailer->isHTML(true);
        $this->mailer->Body = $html;
        return $this;
    }

    /**
     * Set plain text body
     */
    public function setPlainBody(string $text): self
    {
        $this->mailer->AltBody = $text;
        return $this;
    }

    /**
     * Add attachment
     */
    public function addAttachment(string $path, string $name = ''): self
    {
        try {
            $this->mailer->addAttachment($path, $name);
            return $this;
        } catch (Exception $e) {
            throw new Exception("Failed to add attachment: " . $e->getMessage());
        }
    }

    /**
     * Add string attachment
     */
    public function addStringAttachment(string $content, string $filename): self
    {
        try {
            $this->mailer->addStringAttachment($content, $filename);
            return $this;
        } catch (Exception $e) {
            throw new Exception("Failed to add string attachment: " . $e->getMessage());
        }
    }

    /**
     * Send the email
     */
    public function send(): bool
    {
        try {
            return $this->mailer->send();
        } catch (Exception $e) {
            \Log::error('PHPMailer error: ' . $e->getMessage());
            throw new Exception("Failed to send email: " . $e->getMessage());
        }
    }

    /**
     * Get the underlying PHPMailer instance for advanced usage
     */
    public function getMailer(): PHPMailer
    {
        return $this->mailer;
    }
}
