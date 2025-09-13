<?php
require_once 'config/database.php';

try {
    $pdo = getDBConnection();
    
    // Create certificates table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS certificates (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            image VARCHAR(255),
            issuer VARCHAR(255),
            issue_date DATE,
            certificate_url VARCHAR(255),
            verification_code VARCHAR(255),
            skills TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    
    echo "✓ Certificates table created successfully\n";
    
    // Add some sample certificates
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM certificates");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $sampleCertificates = [
            [
                'title' => 'Full Stack Web Development',
                'description' => 'Comprehensive course covering HTML, CSS, JavaScript, PHP, and MySQL',
                'issuer' => 'Coursera',
                'issue_date' => '2024-01-15',
                'certificate_url' => 'https://coursera.org/verify/ABC123',
                'verification_code' => 'ABC123',
                'skills' => 'HTML, CSS, JavaScript, PHP, MySQL'
            ],
            [
                'title' => 'React Developer Certification',
                'description' => 'Advanced React.js development and state management',
                'issuer' => 'Meta',
                'issue_date' => '2024-03-20',
                'certificate_url' => 'https://meta.com/verify/DEF456',
                'verification_code' => 'DEF456',
                'skills' => 'React, JavaScript, Redux, JSX'
            ],
            [
                'title' => 'AWS Cloud Practitioner',
                'description' => 'Amazon Web Services cloud computing fundamentals',
                'issuer' => 'Amazon Web Services',
                'issue_date' => '2024-05-10',
                'certificate_url' => 'https://aws.amazon.com/verify/GHI789',
                'verification_code' => 'GHI789',
                'skills' => 'AWS, Cloud Computing, EC2, S3'
            ]
        ];
        
        $stmt = $pdo->prepare("
            INSERT INTO certificates (title, description, issuer, issue_date, certificate_url, verification_code, skills) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        foreach ($sampleCertificates as $cert) {
            $stmt->execute([
                $cert['title'],
                $cert['description'],
                $cert['issuer'],
                $cert['issue_date'],
                $cert['certificate_url'],
                $cert['verification_code'],
                $cert['skills']
            ]);
        }
        
        echo "✓ Sample certificates added\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
