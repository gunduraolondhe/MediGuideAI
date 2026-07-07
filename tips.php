<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Tips | MediGuide AI</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navigation -->

<nav>

<div class="logo">
<h2>MediGuide AI</h2>
</div>

<ul>
<li><a href="index.php">Home</a></li>
<li><a href="medicine.php">Medicine</a></li>
<li><a href="chatbot.php">AI Chatbot</a></li>
<li><a href="tips.php" class="active">Health Tips</a></li>
<li><a href="about.php">About</a></li>
</ul>

</nav>

<!-- Heading -->

<section class="section">

<h2>Daily Health Tips</h2>

<p>
Healthy habits can improve your physical and mental well-being.
Click the button below to receive a random health tip.
</p>

</section>

<!-- Random Tip -->

<section class="section">

<h3>Your Health Tip</h3>

<div class="card">

<p id="tipText">
Click the button below to view a health tip.
</p>

<button class="btn" onclick="showTip()">
Show Random Tip
</button>

</div>

</section>

<!-- All Tips -->

<section class="section">

<h2>General Health Tips</h2>

<div class="cards">

<div class="card">
<h3>💧 Drink Water</h3>
<p>Drink 2–3 litres of water every day.</p>
</div>

<div class="card">
<h3>🥗 Eat Healthy</h3>
<p>Include fruits and vegetables in your daily meals.</p>
</div>

<div class="card">
<h3>🏃 Exercise</h3>
<p>Exercise for at least 30 minutes every day.</p>
</div>

<div class="card">
<h3>😴 Sleep</h3>
<p>Sleep 7–8 hours every night.</p>
</div>

<div class="card">
<h3>🧼 Hygiene</h3>
<p>Wash your hands before eating and after using the restroom.</p>
</div>

<div class="card">
<h3>🩺 Checkups</h3>
<p>Visit your doctor regularly for routine health checkups.</p>
</div>

</div>

</section>

<footer>

<p>

© 2026 MediGuide AI | SDG 3 - Good Health and Well-being

</p>

</footer>

<script src="script.js"></script>

</body>
</html>