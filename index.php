<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Campus Event Registration System</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6fb;
    color: #333;
}

header {
    background: #172554;
    color: white;
    padding: 20px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}

nav a {
    color: white;
    text-decoration: none;
    margin-left: 15px;
}

.hero {
    background: linear-gradient(135deg, #1e40af, #3b82f6);
    color: white;
    text-align: center;
    padding: 85px 20px;
}

.hero h1 {
    font-size: 36px;
    margin-bottom: 15px;
}

.hero p {
    margin-bottom: 25px;
    line-height: 1.6;
}

.btn {
    display: inline-block;
    background: #facc15;
    color: #172554;
    padding: 13px 25px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
}

.container {
    padding: 45px 7%;
}

.container h2 {
    text-align: center;
    color: #172554;
    margin-bottom: 30px;
}

.events {
    display: grid;
    grid-template-columns:
    repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.event-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 3px 10px rgba(0,0,0,.08);
}

.event-card h3 {
    color: #1e40af;
    margin-bottom: 12px;
}

.event-card p {
    line-height: 1.6;
    color: #666;
}

.about {
    background: white;
    padding: 40px 7%;
    text-align: center;
    line-height: 1.8;
}

footer {
    background: #172554;
    color: white;
    text-align: center;
    padding: 20px;
}

@media(max-width:600px) {
    header {
        flex-direction: column;
        gap: 15px;
    }

    nav a {
        margin: 5px;
        font-size: 13px;
    }

    .hero h1 {
        font-size: 27px;
    }
}
</style>
</head>

<body>

<header>
    <h2>Campus Event System</h2>

    <nav>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
        <a href="records.php">Registrations</a>
    </nav>
</header>

<section class="hero">
    <h1>Welcome to Campus Events!</h1>

    <p>
        Join exciting school activities and
        register for your favorite campus events.
    </p>

    <a href="register.php" class="btn">
        Register Now
    </a>
</section>

<section class="container">
    <h2>Campus Events</h2>

    <div class="events">

        <div class="event-card">
            <h3>Sports Festival</h3>
            <p>Enjoy exciting sports competitions
            and show your teamwork and skills.</p>
        </div>

        <div class="event-card">
            <h3>Foundation Day</h3>
            <p>Celebrate our school's history
            through different activities.</p>
        </div>

        <div class="event-card">
            <h3>Intramurals</h3>
            <p>Participate in games and activities
            with fellow students.</p>
        </div>

        <div class="event-card">
            <h3>Science Fair</h3>
            <p>Explore creativity, innovation,
            and scientific projects.</p>
        </div>

    </div>
</section>

<section class="about">
    <h2>About Our System</h2>

    <p>
        The Campus Event Registration System is designed
        to make student registration for school events
        easier and faster. Students can register online,
        select their preferred events, and view their
        registration information.
    </p>
</section>

<footer>
    <p>
        &copy; 2026 Campus Event Registration System.
        All Rights Reserved.
    </p>
</footer>

</body>
</html>
