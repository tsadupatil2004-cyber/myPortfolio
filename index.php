<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanvi Sadupatil | Portfolio</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="logo">Tanvi<span>.</span></div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>

    <header id="home" class="hero">
        <div class="hero-container">
            <div class="hero-text">
                <h1>Hi, I'm <span class="highlight">Tanvi Sadupatil</span></h1>
                <p><strong>B.Tech Data Science Student</strong> with a strong foundation in Python, SQL , ML , Java , HTML , CSS specializing in data visualization using Tableau and Power BI for actionable business insights.</p>
                <p>Seeking to apply analytical abilities to real-world challenges in a data-driven organization. </p>
                <div class="hero-buttons">
                    <a href="#contact" class="btn">Contact Me</a>
                    <a href="TanviSadupatil_resume.docx" class="btn btn-outline" download>Download Resume</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="me.jpg" alt="Tanvi Sadupatil">
            </div>
        </div>
    </header>

    <section id="skills" class="section">
        <h2 class="section-title">Technical Skills</h2>
        <div class="skills-grid">
            <div class="skill-card"><h3>Languages</h3><p>Python , Java , SQL , C , C++ , HTML , CSS, JS</p></div>
            <div class="skill-card"><h3>Tools</h3><p>Tableau , Power BI , Excel</p></div>
            <div class="skill-card"><h3>Databases</h3><p>MySQL, XAMPP</p></div>
        </div>
    </section>

    <section id="projects" class="section">
        <h2 class="section-title">Featured Projects</h2>
        <div class="project-grid">
            <div class="project-card">
                <h3>Student Attendance Management System</h3>
                <p>Automated the manual tracking of student records by building a script that processes CSV data into monthly reports.Designed a feature to auto-generate communication-ready Excel sheets for parent-teacher updates, reducing administrative workload by 40%.
                   Tools : Python, CSV, Jupyter Notebook</p>
            </div>
            <div class="project-card">
                <h3>Loan Eligibility Prediction</h3>
                <p>Developed a Logistic Regression model to automate loan approvals; managed the full pipeline from data cleaning to evaluation using ROC-AUC and Confusion Matrices.
Data Optimization: Cleaned and preprocessed raw industrial data, handling missing values and feature encoding to improve model accuracy and processing speed.
•	Libraries: Pandas, NumPy, Scikit-learn, Seaborn, Matplotlib.
•	Techniques: Exploratory Data Analysis (EDA), Logistic Regression, Data Cleaning, Predictive Modeling.
•	Evaluation: ROC-AUC Curve, Confusion Matrix, Accuracy Score.
</p>
            </div>
        </div>
    </section>

    <section id="contact" class="section">
        <div class="contact-box">
            <h2>Get In Touch</h2>
            <form id="contactForm" action="process.php" method="POST">
                <input type="text" name="name" id="name" placeholder="Name" required>
                <input type="email" name="email" id="email" placeholder="Email" required>
                <textarea name="message" id="message" placeholder="Message" required></textarea>
                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>