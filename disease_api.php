<?php
require_once 'backend/db_fixed.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

// Handle photo upload for disease detection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['disease_photo'])) {
    try {
        $uploadDir = 'uploads/diseases/';
        
        // Create directory if it doesn't exist
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $fileType = $_FILES['disease_photo']['type'];
        
        if (!in_array($fileType, $allowedTypes)) {
            echo json_encode(['error' => 'Invalid file type. Please upload a JPEG, PNG, GIF, or WebP image.']);
            exit;
        }
        
        // Validate file size (max 10MB)
        if ($_FILES['disease_photo']['size'] > 10 * 1024 * 1024) {
            echo json_encode(['error' => 'File size too large. Please upload an image smaller than 10MB.']);
            exit;
        }
        
        // Generate unique filename
        $fileExtension = pathinfo($_FILES['disease_photo']['name'], PATHINFO_EXTENSION);
        $fileName = 'disease_' . uniqid() . '_' . time() . '.' . $fileExtension;
        $uploadFile = $uploadDir . $fileName;
        
        // Move uploaded file
        if (move_uploaded_file($_FILES['disease_photo']['tmp_name'], $uploadFile)) {
            // For now, return a simple analysis (in a real app, you'd use AI/ML)
            $analysis = analyzeDiseasePhoto($uploadFile);
            echo json_encode([
                'success' => true,
                'photo_url' => $uploadFile,
                'analysis' => $analysis
            ]);
        } else {
            echo json_encode(['error' => 'Failed to upload image. Please try again.']);
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Upload failed: ' . $e->getMessage()]);
    }
    exit;
}

// Get diseases with search and filter
try {
    $search = sanitize($_GET['search'] ?? '');
    $severity = sanitize($_GET['severity'] ?? '');
    
    // Base query for diseases
    $query = "SELECT * FROM diseases WHERE 1=1";
    $params = [];
    
    // Add search filter
    if (!empty($search)) {
        $query .= " AND (name LIKE ? OR symptoms LIKE ? OR affected_plants LIKE ? OR description LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    // Add severity filter
    if (!empty($severity)) {
        $query .= " AND severity = ?";
        $params[] = $severity;
    }
    
    $query .= " ORDER BY severity DESC, name ASC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $diseases = $stmt->fetchAll();
    
    echo json_encode($diseases);
    
} catch (PDOException $e) {
    error_log("Error fetching diseases: " . $e->getMessage());
    echo json_encode(['error' => 'Failed to fetch diseases']);
}

// Simple disease photo analysis (placeholder for AI/ML integration)
function analyzeDiseasePhoto($photoPath) {
    // This is a simplified analysis - in a real app, you'd use AI/ML
    $possibleDiseases = [
        [
            'name' => 'Leaf Spot',
            'confidence' => 75,
            'description' => 'Dark spots detected on leaves',
            'recommended_remedies' => ['Fungicide spray', 'Remove affected leaves', 'Improve air circulation'],
            'recommended_fertilizers' => ['Balanced NPK fertilizer', 'Calcium supplement']
        ],
        [
            'name' => 'Powdery Mildew',
            'confidence' => 60,
            'description' => 'White powdery coating visible',
            'recommended_remedies' => ['Neem oil spray', 'Baking soda solution', 'Fungicide'],
            'recommended_fertilizers' => ['Potassium-rich fertilizer', 'Silica supplement']
        ],
        [
            'name' => 'Aphids',
            'confidence' => 80,
            'description' => 'Small insects detected on plant',
            'recommended_remedies' => ['Insecticidal soap', 'Neem oil', 'Ladybugs'],
            'recommended_fertilizers' => ['Nitrogen-rich fertilizer', 'Iron supplement']
        ],
        [
            'name' => 'Root Rot',
            'confidence' => 85,
            'description' => 'Root system appears damaged',
            'recommended_remedies' => ['Repot with fresh soil', 'Reduce watering', 'Apply fungicide'],
            'recommended_fertilizers' => ['Root stimulator', 'Mycorrhizal fungi']
        ],
        [
            'name' => 'Spider Mites',
            'confidence' => 70,
            'description' => 'Fine webbing and stippling detected',
            'recommended_remedies' => ['Increase humidity', 'Miticide spray', 'Neem oil'],
            'recommended_fertilizers' => ['Silica supplement', 'Balanced fertilizer']
        ]
    ];
    
    // Return random analysis for demo (replace with actual AI analysis)
    return $possibleDiseases[array_rand($possibleDiseases)];
}
?>



