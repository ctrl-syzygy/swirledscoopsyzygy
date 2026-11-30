<?php
$shopName = "Swirled Scoops by Syzygy";
$welcome = "Handcrafted small-batch ice cream, churned fresh every morning.";
$tagline = "Your daily scoop of happiness in every waffle cone.";

// Switch statement for daily parlor special
$dayToday = "Monday";
switch ($dayToday) {
    case "Monday":
        $promoMessage = "Monday Treat: Free waffle cone upgrade on any double scoop!";
        break;
    case "Wednesday":
        $promoMessage = "Midweek Chill: 10% off all fruit and berry flavors.";
        break;
    case "Friday":
        $promoMessage = "Friday Swirl: Buy 2 pints, get 1 single scoop cup free.";
        break;
    default:
        $promoMessage = "Weekend Scoop: Try our limited-batch Ube Macapuno!";
        break;
}

// Conditional statement for shop open/closed status
$currentHour = 17;
if ($currentHour >= 10 && $currentHour < 21) {
    $storeStatus = "Open Now (10:00 AM - 9:00 PM)";
} else {
    $storeStatus = "Currently Closed (Opens at 10:00 AM)";
}
?>

<?php require 'header.php'; ?>

<section class="section">
    <span class="status-pill"><?php echo $storeStatus; ?></span>
    <h1>Welcome to <?php echo $shopName; ?></h1>
    <p><?php echo $welcome; ?></p>
    <p><?php echo $tagline; ?></p>
    <p class="promo-highlight"><?php echo $promoMessage; ?></p>

    <a href="menu.php" class="view">Explore Our Menu</a>
</section>

<?php include 'footer.php'; ?>