<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskRabbit Clone - Homepage</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffe4e6;
            color: #333;
        }
        header {
            background-color: #ffccd5;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        header h1 {
            margin: 0;
            font-size: 2.5em;
            color: #c71585;
        }
        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #c71585;
            font-weight: bold;
            font-size: 1.1em;
        }
        nav a:hover {
            color: #800080;
        }
        .hero {
            text-align: center;
            padding: 50px 20px;
            background: linear-gradient(to bottom, #ffccd5, #ffe4e6);
        }
        .hero h2 {
            font-size: 2em;
            color: #c71585;
        }
        .services {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
        }
        .service-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 250px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s;
        }
        .service-card:hover {
            transform: scale(1.05);
        }
        .service-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
        }
        .service-card h3 {
            color: #c71585;
            margin: 10px 0;
        }
        footer {
            background-color: #ffccd5;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        @media (max-width: 768px) {
            .service-card {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>TaskRabbit Clone</h1>
        <nav>
            <a href="#" onclick="navigate('signup.html')">Sign Up</a>
            <a href="#" onclick="navigate('login.html')">Login</a>
            <a href="#" onclick="navigate('post_task.html')">Post a Task</a>
            <a href="#" onclick="navigate('search_taskers.html')">Find Taskers</a>
        </nav>
    </header>
    <section class="hero">
        <h2>Hire Local Professionals for Any Task</h2>
        <p>From cleaning to moving, find trusted taskers in your area!</p>
    </section>
    <section class="services">
        <div class="service-card">
            <img src="https://via.placeholder.com/150" alt="Cleaning">
            <h3>Cleaning</h3>
            <p>Professional cleaning services for your home or office.</p>
        </div>
        <div class="service-card">
            <img src="https://via.placeholder.com/150" alt="Handyman">
            <h3>Handyman</h3>
            <p>Fixes and repairs done quickly and efficiently.</p>
        </div>
        <div class="service-card">
            <img src="https://via.placeholder.com/150" alt="Moving">
            <h3>Moving Help</h3>
            <p>Assistance with packing and moving your belongings.</p>
        </div>
    </section>
    <footer>
        <p>&copy; 2025 TaskRabbit Clone. All rights reserved.</p>
    </footer>
    <script>
        function navigate(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>