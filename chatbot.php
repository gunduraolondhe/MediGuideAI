<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Health Chatbot | MediGuide AI</title>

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
        <li><a href="chatbot.php" class="active">AI Chatbot</a></li>
        <li><a href="tips.php">Health Tips</a></li>
        <li><a href="about.php">About</a></li>
    </ul>

</nav>

<section class="section">

<h2>AI Health Assistant</h2>

<p>
Ask simple health-related questions and receive basic guidance.
</p>

</section>

<div class="chat-box">

<div id="chatArea">

<div class="bot">
<b>AI:</b> Hello! I am your MediGuide AI Assistant.<br>
Ask me about fever, headache, cough, cold, medicine, water or exercise.
</div>

</div>

<input
type="text"
id="userInput"
placeholder="Type your question here..."
>

<br><br>

<button onclick="sendMessage()">
Send
</button>

</div>

<footer>

<p>

© 2026 MediGuide AI | SDG 3 - Good Health & Well-being

</p>

</footer>

<script src="script.js"></script>

</body>
</html>