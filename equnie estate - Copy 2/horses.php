<?php
require_once __DIR__ . '/data base/db.php';
session_start();






// Get filter parameters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';
$breed = isset($_GET['breed']) ? trim($_GET['breed']) : '';
$min_price = isset($_GET['min_price']) ? $_GET['min_price'] : '';
$max_price = isset($_GET['max_price']) ? $_GET['max_price'] : '';
$min_age = isset($_GET['min_age']) ? (int)$_GET['min_age'] : '';
$max_age = isset($_GET['max_age']) ? (int)$_GET['max_age'] : '';
$gender = isset($_GET['gender']) ? $_GET['gender'] : '';
$training_level = isset($_GET['training_level']) ? $_GET['training_level'] : '';
$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12; // Horses per page
$offset = ($page - 1) * $limit;

// Build the WHERE clause
$where_conditions = ["h.status = 'available'"];
$params = [];
$types = "";

if (!empty($search)) {
    $where_conditions[] = "(h.name LIKE ? OR h.breed LIKE ? OR h.description LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "sss";
}

if (!empty($category)) {
    $where_conditions[] = "h.category_id = ?";
    $params[] = $category;
    $types .= "i";
}

if (!empty($breed)) {
    $where_conditions[] = "h.breed = ?";
    $params[] = $breed;
    $types .= "s";
}

if (!empty($min_price)) {
    $where_conditions[] = "h.price >= ?";
    $params[] = $min_price;
    $types .= "d";
}

if (!empty($max_price)) {
    $where_conditions[] = "h.price <= ?";
    $params[] = $max_price;
    $types .= "d";
}

if ($min_age !== '') {
    $where_conditions[] = "h.age >= ?";
    $params[] = $min_age;
    $types .= "i";
}

if ($max_age !== '') {
    $where_conditions[] = "h.age <= ?";
    $params[] = $max_age;
    $types .= "i";
}

if (!empty($gender)) {
    $where_conditions[] = "h.gender = ?";
    $params[] = $gender;
    $types .= "s";
}

if (!empty($training_level)) {
    $where_conditions[] = "h.training_level = ?";
    $params[] = $training_level;
    $types .= "s";
}

if (!empty($location)) {
    $where_conditions[] = "h.location LIKE ?";
    $params[] = "%$location%";
    $types .= "s";
}

$where_clause = implode(" AND ", $where_conditions);

// Support demo mode / PDO / MySQLi
if (function_exists('isDemoMode') && isDemoMode()) {
    $demoHorses = getDemoHorses();
    $horses_rows = $demoHorses;
    $total_horses = count($horses_rows);
    $total_pages = max(1, ceil($total_horses / $limit));
    $categories_rows = getDemoCategories();
    $breed_options = array_values(array_unique(array_map(function($h){ return $h['breed']; }, $demoHorses)));
    sort($breed_options);
} elseif ($conn instanceof PDO) {
    // Count
    $count_query = "SELECT COUNT(*) as total FROM horses h LEFT JOIN categories c ON h.category_id = c.id WHERE $where_clause";
    $count_stmt = $conn->prepare($count_query);
    $count_stmt->execute($params);
    $total_horses = (int)$count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
    $total_pages = max(1, ceil($total_horses / $limit));

    // Horses with pagination
    $query = "SELECT h.*, c.name as category_name, u.name as seller_name, u.location as seller_location,
              (SELECT image_path FROM horse_images WHERE horse_id = h.id AND is_primary = 1 LIMIT 1) as primary_image
              FROM horses h 
              LEFT JOIN categories c ON h.category_id = c.id 
              LEFT JOIN users u ON h.user_id = u.id 
              WHERE $where_clause 
              ORDER BY h.featured DESC, h.created_at DESC 
              LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($query);
    $pdoParams = array_merge($params, [$limit, $offset]);
    $stmt->execute($pdoParams);
    $horses_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Categories
    $catStmt = $conn->query("SELECT * FROM categories ORDER BY name");
    $categories_rows = $catStmt->fetchAll(PDO::FETCH_ASSOC);
    $breedStmt = $conn->query("SELECT DISTINCT breed FROM horses ORDER BY breed");
    $breed_options = array_map(function($r){ return $r['breed']; }, $breedStmt->fetchAll(PDO::FETCH_ASSOC));
} else {
    // Assume MySQLi
    // Get total count for pagination
    $count_query = "SELECT COUNT(*) as total FROM horses h LEFT JOIN categories c ON h.category_id = c.id WHERE $where_clause";
    $count_stmt = $conn->prepare($count_query);
    if (!empty($params)) {
        $count_stmt->bind_param($types, ...$params);
    }
    $count_stmt->execute();
    $total_horses = $count_stmt->get_result()->fetch_assoc()['total'];
    $total_pages = ceil($total_horses / $limit);

    // Get horses with pagination
    $query = "SELECT h.*, c.name as category_name, u.name as seller_name, u.location as seller_location,
              (SELECT image_path FROM horse_images WHERE horse_id = h.id AND is_primary = 1 LIMIT 1) as primary_image
              FROM horses h 
              LEFT JOIN categories c ON h.category_id = c.id 
              LEFT JOIN users u ON h.user_id = u.id 
              WHERE $where_clause 
              ORDER BY h.featured DESC, h.created_at DESC 
              LIMIT ? OFFSET ?";

    $stmt = $conn->prepare($query);
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $horses = $stmt->get_result();

    // Get categories for filter dropdown
    $categories_result = $conn->query("SELECT * FROM categories ORDER BY name");
    $breed_res = $conn->query("SELECT DISTINCT breed FROM horses ORDER BY breed");
    $breed_options = [];
    if ($breed_res) { while($r = $breed_res->fetch_assoc()) { $breed_options[] = $r['breed']; } }
}

// Normalize data structures for rendering
if (!isset($horses_rows)) {
    $horses_rows = [];
    if (isset($horses) && $horses) {
        while ($row = $horses->fetch_assoc()) { $horses_rows[] = $row; }
    }
}
if (!isset($categories_rows)) {
    $categories_rows = [];
    if (isset($categories_result) && $categories_result) {
        while ($row = $categories_result->fetch_assoc()) { $categories_rows[] = $row; }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Horses - Horse Trading Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include('includes/navbar.php'); ?>

<div class="horses-page">
    <!-- Search and Filters Section -->
    <div class="search-section">
        <div class="container">
            <h1>Find Your Perfect Horse</h1>
            <form method="GET" class="search-form">
                <div class="search-row">
                    <div class="search-input-group">
                        <input type="text" name="search" placeholder="Search horses by name, breed..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="search-btn">Search</button>
                    </div>
                </div>
                
                <div class="filters-row">
                    <select name="breed">
                        <option value="">All Breeds</option>
                        <?php foreach ($breed_options as $b): ?>
                            <option value="<?php echo htmlspecialchars($b); ?>" 
                                    <?php echo $breed === $b ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($b); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    
                    <select name="gender">
                        <option value="">Any Gender</option>
                        <option value="male" <?php echo $gender == 'male' ? 'selected' : ''; ?>>Stallion</option>
                        <option value="female" <?php echo $gender == 'female' ? 'selected' : ''; ?>>Mare</option>
                        <option value="gelding" <?php echo $gender == 'gelding' ? 'selected' : ''; ?>>Gelding</option>
                    </select>
                    
                    <select name="training_level">
                        <option value="">Any Training Level</option>
                        <option value="untrained" <?php echo $training_level == 'untrained' ? 'selected' : ''; ?>>Untrained</option>
                        <option value="basic" <?php echo $training_level == 'basic' ? 'selected' : ''; ?>>Basic</option>
                        <option value="intermediate" <?php echo $training_level == 'intermediate' ? 'selected' : ''; ?>>Intermediate</option>
                        <option value="advanced" <?php echo $training_level == 'advanced' ? 'selected' : ''; ?>>Advanced</option>
                        <option value="professional" <?php echo $training_level == 'professional' ? 'selected' : ''; ?>>Professional</option>
                    </select>
                    
                    <input type="text" name="location" placeholder="Location" 
                           value="<?php echo htmlspecialchars($location); ?>">
                    
                    <input type="number" name="min_price" placeholder="Min Price" 
                           value="<?php echo htmlspecialchars($min_price); ?>">
                    
                    <input type="number" name="max_price" placeholder="Max Price" 
                           value="<?php echo htmlspecialchars($max_price); ?>">
                    
                    <input type="number" name="min_age" placeholder="Min Age" 
                           value="<?php echo htmlspecialchars($min_age); ?>">
                    
                    <input type="number" name="max_age" placeholder="Max Age" 
                           value="<?php echo htmlspecialchars($max_age); ?>">
                    
                    <button type="submit" class="filter-btn">Filter</button>
                    <a href="horses.php" class="clear-btn">Clear</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Section -->
    <div class="results-section">
        <div class="container">
            <div class="results-header">
                <h2><?php echo $total_horses; ?> Horses Found</h2>
                <?php if (isset($_SESSION['email'])): ?>
                    <a href="add_horse.php" class="btn btn-primary">+ List Your Horse</a>
                <?php endif; ?>
            </div>

            <?php if (!empty($horses_rows)): ?>
                <div class="horses-grid">
                    <?php foreach ($horses_rows as $horse): ?>
                        <div class="horse-card">
                            <div class="horse-image">
                                <?php 
                                $img = '';
                                if (isset($horse['primary_image']) && $horse['primary_image']) {
                                    $img = $horse['primary_image'];
                                } elseif (isset($horse['image']) && $horse['image'] && $horse['image'] !== 'horse_photo.jpg') {
                                    $img = $horse['image'];
                                } else {
                                    $breedSlug = isset($horse['breed']) ? strtolower(preg_replace('/[^a-z0-9]+/i', '-', $horse['breed'])) : '';
                                    $img = $breedSlug ? ("images/breeds/" . $breedSlug . ".jpg") : 'horse_photo.jpg';
                                }
                                ?>
                                <img src="<?php echo htmlspecialchars($img); ?>" 
                                     alt="<?php echo htmlspecialchars($horse['name']); ?>">
                                <?php if (!empty($horse['featured'])): ?>
                                    <span class="featured-badge">Featured</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="horse-info">
                                <h3><?php echo htmlspecialchars($horse['name']); ?></h3>
                                <p class="breed"><?php echo htmlspecialchars($horse['breed']); ?></p>
                                <div class="horse-details">
                                    <span class="age"><?php echo isset($horse['age']) ? (int)$horse['age'] : 0; ?> years</span>
                                    <span class="gender"><?php echo isset($horse['gender']) ? ucfirst($horse['gender']) : ''; ?></span>
                                    <?php if (!empty($horse['height'])): ?>
                                        <span class="height"><?php echo htmlspecialchars($horse['height']); ?> hands</span>
                                    <?php endif; ?>
                                </div>
                                <p class="location">📍 <?php echo htmlspecialchars($horse['location']); ?></p>
                                <p class="price">$<?php echo number_format($horse['price'], 2); ?></p>
                                <div class="card-actions">
                                    <a href="horse_detail.php?id=<?php echo $horse['id']; ?>" class="btn btn-primary">View Details</a>
                                    <?php if (isset($_SESSION['email'])): ?>
                                        <button class="btn btn-secondary favorite-btn" data-horse-id="<?php echo $horse['id']; ?>">♡</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>" class="page-btn">← Previous</a>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>" 
                               class="page-btn <?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>" class="page-btn">Next →</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="no-results">
                    <h3>No horses found</h3>
                    <p>Try adjusting your search criteria or <a href="horses.php">browse all horses</a>.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<script>
// Favorite functionality
document.querySelectorAll('.favorite-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const horseId = this.dataset.horseId;
        // Add AJAX call to toggle favorite
        fetch('ajax/toggle_favorite.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({horse_id: horseId})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.textContent = data.is_favorite ? '♥' : '♡';
                this.classList.toggle('active');
            }
        });
    });
});
</script>

</body>
</html>