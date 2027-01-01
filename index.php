
<!DOCTYPE html>
<html lang="en">

<head>
    <title>My Personal Portfolio</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">
</head>

<body>

   <!-- Navigation Bar -->

<nav class="navbar">

    <h2>MyPortfolio</h2>

    <div class="menu-icon" onclick="toggleMenu()">
        ☰
    </div>

    <ul id="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#education">Education</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>

</nav>

    
<!-- Home Section -->

<section id="home" class="home">

    <div class="home-content">

        <h3>Hello, I'm</h3>

        <h1>Vennala</h1>

        <h2>Aspiring Software Developer</h2>
        <p id="greeting"></p>
        <a href="files/Vennala_Resume.pdf"
   class="btn"
   download>
   Download My Resume
</a>
        <p>
            I am a Computer Science Engineering student
            passionate about programming, web development
            and building creative applications.
        </p>

        <button type="button" class="btn" onclick="showMessage()">
    Contact Me
</button>
    </div>

    <div class="home-image">

        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400"
     alt="Profile Photo">

    </div>

</section>

<!-- About Section -->

<section id="about" class="about">

    <h1>About Me</h1>

    <div class="about-content">

        <h2>I'm Vennala</h2>

        <h3>Computer Science Engineering</h3>

        <p>
            I am pursuing my Bachelor of Engineering
            in Computer Science and Engineering at
            SJC Institute of Technology.

            I am passionate about software development,
            programming and web technologies.

            I enjoy learning new technologies and
            developing practical projects that solve
            real-world problems.
        </p>

        <p>
            My goal is to become a skilled software
            developer and continuously improve
            my technical knowledge.
        </p>

    </div>

</section>

<!-- Education Section -->

<section id="education" class="education">

    <h1>My Education</h1>

    <div class="education-container">

        <div class="education-card">

            <h2>Bachelor of Engineering</h2>

            <h3>Computer Science and Engineering</h3>

            <p>SJC Institute of Technology</p>

            <p>2023 - 2027</p>

            <h4>CGPA: 9.29 / 10</h4>

        </div>

        <div class="education-card">

            <h2>Higher Secondary Education</h2>

            <p>12th Standard</p>

            <h4>Percentage: 93%</h4>

        </div>

        <div class="education-card">

            <h2>Secondary Education</h2>

            <p>10th Standard</p>

            <h4>Percentage: 94.24%</h4>

        </div>

    </div>

</section>
<!-- Skills Section -->

<section id="skills" class="skills">

    <h1>My Skills</h1>

    <div class="skills-container">

        <div class="skill-card">
            <h2>HTML</h2>
            <p>Webpage Structure</p>
        </div>

        <div class="skill-card">
            <h2>CSS</h2>
            <p>Webpage Styling</p>
        </div>

        <div class="skill-card">
            <h2>JavaScript</h2>
            <p>Webpage Interactivity</p>
        </div>

        <div class="skill-card">
            <h2>PHP</h2>
            <p>Backend Development - Learning</p>
        </div>

        <div class="skill-card">
            <h2>Python</h2>
            <p>Programming</p>
        </div>

        <div class="skill-card">
            <h2>Java</h2>
            <p>Object-Oriented Programming</p>
        </div>

    </div>

</section>
<!-- Projects Section -->

<section id="projects" class="projects">

    <h1>My Projects</h1>

    <div class="projects-container">

        <div class="project-card">
            <h2>Personal Portfolio Website</h2>
            <p>A responsive personal website created using HTML, CSS and JavaScript.</p>
            <p><strong>Technologies:</strong> HTML, CSS, JavaScript</p>
        </div>

        <div class="project-card">
            <h2>ResumeLens AI</h2>
            <p>A resume analysis application designed to help users understand and improve their resumes.</p>
            <p><strong>Technologies:</strong> Python, Flask</p>
            <p><em>Project in development</em></p>
        </div>

        <div class="project-card">
            <h2>URL Shortener</h2>
            <p>A planned application to shorten long URLs and track link activity.</p>
            <p><strong>Technologies:</strong> Python</p>
            <p><em>Planned project</em></p>
        </div>

    </div>

</section>
<!-- Contact Section -->

<section id="contact" class="contact">

    <h1>Contact Me</h1>

    <p>Feel free to contact me for opportunities or collaborations.</p>

    <div class="contact-info">

        <p><strong>Email:</strong> your-email@example.com</p>

        <p><strong>GitHub:</strong>
            <a href="https://github.com/Vennala-G" target="_blank">
                Visit my GitHub
            </a>
        </p>

        <p><strong>LinkedIn:</strong>
            <a href="YOUR_LINKEDIN_URL" target="_blank">
                Visit my LinkedIn
            </a>
        </p>

    </div>

</section>
<!-- Footer Section -->

<footer class="footer">

    <h3>Vennala's Portfolio</h3>

    <p>Thank you for visiting my personal portfolio!</p>

    <a href="#home">Back to Top ↑</a>

    <p class="copyright">
        &copy; 2027 Vennala. All Rights Reserved.
    </p>

</footer>
<!-- Back to Top Button -->

<button id="backToTop" onclick="scrollToTop()">
    ↑
</button>
<script src="script.js"></script>
</body>
</html>
