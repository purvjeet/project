<?php
session_start();
require_once __DIR__ . '/data base/db.php';

// Build breed options like horses.php
$breed_options = [];
if (function_exists('isDemoMode') && isDemoMode()) {
    if (function_exists('getDemoHorses')) {
        $demoHorses = getDemoHorses();
        $breed_options = array_values(array_unique(array_map(function($h){ return $h['breed']; }, $demoHorses)));
        sort($breed_options);
    }
} elseif ($conn instanceof PDO) {
    $stmt = $conn->query("SELECT DISTINCT breed FROM horses ORDER BY breed");
    $breed_options = array_map(function($r){ return $r['breed']; }, $stmt->fetchAll(PDO::FETCH_ASSOC));
} else {
    // Assume MySQLi
    $res = $conn->query("SELECT DISTINCT breed FROM horses ORDER BY breed");
    if ($res) { while ($r = $res->fetch_assoc()) { $breed_options[] = $r['breed']; } }
}

include('includes/navbar.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EQUINE ESTATE  - Buy and Sell Horses Online</title>
    <meta name="description" content="The premier marketplace for buying and selling horses. Find your perfect horse or list your horse for sale.">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <h1>Find Your Perfect Horse</h1>
        <p>The world's leading marketplace for buying and selling horses</p>
        <div class="hero-actions">
            <a href="horses.php" class="btn btn-primary">Browse Horses</a>
            <a href="add_horse.php" class="btn btn-primary">Sell Your Horse</a>
        </div>
    </div>
</section>

<!-- Quick Search Section -->
<section class="quick-search-section">
    <div class="container">
        <h2>Start Your Search</h2>
        <form action="horses.php" method="GET" class="quick-search-form">
            <div class="search-inputs">
                <input type="text" name="search" placeholder="Search by breed, name, or description...">
                <select name="breed">
                    <option value="">All Breeds</option>
<?php foreach ($breed_options as $b): ?>
                    <option value="<?php echo htmlspecialchars($b); ?>"><?php echo htmlspecialchars($b); ?></option>
<?php endforeach; ?>
                </select>
                <input type="number" name="max_price" placeholder="Max Price">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </form>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <h2 class="text-center">Why Choose Equine estate ?</h2>
        <div class="features-grid">
           <div class="feature-card">
    <div class="feature-icon">🔍</div>
    <h3>Advanced Search</h3>
    <p>Find horses by breed, age, training level, location, and more with our powerful search filters.</p>
</div>

<div class="feature-card">
    <div class="feature-icon">📱</div>
    <h3>Easy Listing</h3>
    <p>List your horse in minutes with our user-friendly interface and reach thousands of buyers.</p>
</div>

<div class="feature-card">
    <div class="feature-icon">🤝</div>
    <h3>Expert Support</h3>
    <p>Get help from our team of horse experts throughout your buying or selling journey.</p>
</div>

<div class="feature-card">
    <div class="feature-icon">🐴</div>
    <h3>Quality Accessories</h3>
    <p>Browse and purchase top-quality horse gear, saddles, bridles, and more from trusted brands to keep your horse comfortable and safe.</p>
</div>

<div class="feature-card">
    <div class="feature-icon">🚚</div>
    <h3>Fast Delivery & Pickup</h3>
    <p>Enjoy quick shipping or convenient local pickup options for horses, accessories, and equipment, making buying and selling hassle-free.</p>
</div>

<div class="feature-card">
    <div class="feature-icon">🛡️</div>
    <h3>Secure Platform</h3>
    <p>Safe and secure transactions with verified sellers and comprehensive horse information.</p>
</div>

        </div>
    </div>
</section>



<!-- Statistics Section -->


<!-- Call to Action Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Get Started?</h2>
            <p>Join thousands of horse enthusiasts buying and selling on HorseTrader</p>
            <div class="cta-buttons">
                <?php if (!isset($_SESSION['email'])): ?>
                    <a href="register.php" class="btn btn-primary">Join Now</a>
                    <a href="horses.php" class="btn btn-primary">Find Horses</a>
                <?php else: ?>
                    <a href="add_horse.php" class="btn btn-primary">List Your Horse</a>
                    <a href="horses.php" class="btn btn-primary">Find Horses</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>

<style>
/* Additional styles for homepage */
.quick-search-section {
    background: transparent;
    padding: 60px 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.quick-search-section h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #2c3e50;
}

.quick-search-form {
    max-width: 800px;
    margin: 0 auto;
}

.search-inputs {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 15px;
}

.search-inputs input, .search-inputs select {
    padding: 15px;
    border: 2px solid #e1e8ed;
    border-radius: 8px;
    font-size: 16px;
}

.featured-horses-section {
    background: #f8f9fa;
    padding: 80px 0;
}

.featured-horses-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

.stats-section {
    background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
    color: white;
    padding: 80px 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 40px;
}

.stat-item {
    text-align: center;
}

.stat-item h3 {
    font-size: 3rem;
    margin-bottom: 10px;
    color: #f39c12;
}

.cta-section {
    background: transparent;
    padding: 80px 0;
}

.cta-content {
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

.cta-content h2 {
    font-size: 2.5rem;
    margin-bottom: 20px;
    color: #2c3e50;
}

.cta-content p {
    font-size: 1.2rem;
    margin-bottom: 30px;
    color: #ffffff;
}

.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
}

.hero-actions {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 30px;
}

.no-featured {
    grid-column: 1 / -1;
    text-align: center;
    padding: 40px;
}

@media (max-width: 768px) {
    .search-inputs {
        grid-template-columns: 1fr;
    }
    
    .hero-actions, .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
}
</style>

</body>
</html>
