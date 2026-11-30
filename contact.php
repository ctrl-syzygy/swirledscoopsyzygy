<?php
$contactInfo = [
    "email" => "hello@syzygyscoopswirled.com",
    "phone" => "0XXX-XXX-XXXX",
    "address" => "City of San Fernando, Pampanga"
];

$weekDays = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"];
$i = 0;
?>

<?php require 'header.php'; ?>

<main class="contact">
    <h1>Contact & Hours</h1>
    <p>We would love to hear your flavor suggestions and reviews!</p>

    <div class="contact-card">
        <h3>Email</h3>
        <p><?php echo $contactInfo["email"]; ?></p>

        <h3>Phone</h3>
        <p><?php echo $contactInfo["phone"]; ?></p>

        <h3>Address</h3>
        <p><?php echo $contactInfo["address"]; ?></p>
    </div>

    <div class="hours-card">
        <h3>Weekly Parlor Hours</h3>
        <ul class="hours-list">
            <?php while ($i < count($weekDays)): ?>
                <?php
                    $day = $weekDays[$i];
                    if ($day == "Saturday" || $day == "Sunday") {
                        $hours = "10:00 AM - 10:00 PM";
                    } else {
                        $hours = "10:00 AM - 9:00 PM";
                    }
                ?>
                <li><span><?php echo $day; ?></span><span><?php echo $hours; ?></span></li>
                <?php $i++; ?>
            <?php endwhile; ?>
        </ul>
    </div>
</main>

<?php include 'footer.php'; ?>