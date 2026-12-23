<script setup lang="ts">
import { Head } from '@inertiajs/vue3';

type Project = {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
};

defineProps<{ projects: Project[] }>();

const profile = {
    name: 'Alfredo Almaza',
    title: 'Information Systems Student & Aspiring Systems Analyst',
    intro: 'I bridge business needs and technology by designing structured, data-driven information systems and streamlined digital workflows.',
    goal: 'My career goal is to become a dependable systems analyst and developer who turns complex organizational processes into clear, reliable, and user-centered software solutions.',
    tagline: 'Connecting people, data, and processes through thoughtful information systems.',
    photo: '/images/profile.jpg',
};

const aboutParagraphs = [
    'My name is Alfredo Almaza, an Information Systems student passionate about how technology supports smarter decisions and smoother daily operations.',
    'From modeling databases and mapping business workflows to building practical web applications, I enjoy creating systems that solve real problems efficiently.',
];

const hobbies = ['Systems analysis', 'Exploring tech tools', 'Data organization', 'Problem solving'];

const goals = [
    'Become a skilled systems analyst and developer',
    'Design scalable and secure business information systems',
    'Strengthen my data modeling and analytics capabilities',
    'Keep adapting to emerging enterprise technologies',
];

const academic =
    'I am currently pursuing a degree in Information Systems. My coursework focuses on systems analysis and design, database management, enterprise architecture, project management, and web-based application development.';

const skills = [
    { name: 'Systems Analysis & Design', description: 'Gathering requirements and modeling workflows with DFDs and ERDs.' },
    { name: 'Database Management (SQL)', description: 'Designing normalized relational schemas and writing structured queries.' },
    { name: 'UI/UX & Prototyping', description: 'Creating clean wireframes and user-centered system interfaces.' },
    { name: 'Business Process Modeling', description: 'Mapping, evaluating, and optimizing organizational operations.' },
    { name: 'Data Analytics & Reporting', description: 'Transforming raw records into clear, actionable insights.' },
    { name: 'IT Project Management', description: 'Planning deliverables and guiding systems through the SDLC.' },
];
</script>

<template>
    <Head title="Alfredo Almaza | Portfolio" />

    <div class="portfolio">
        <!-- Ambient Glass Orbs -->
        <div class="ambient-bg" aria-hidden="true">
            <span class="orb orb-1" />
            <span class="orb orb-2" />
            <span class="orb orb-3" />
        </div>

        <main class="container">
            <!-- Bento Hero Row -->
            <section id="home" class="bento-hero">
                <div class="glass-panel hero-main">
                    <span class="eyebrow">Portfolio</span>
                    <h1>Hi, I'm {{ profile.name }}</h1>
                    <h2>{{ profile.title }}</h2>
                    <p>{{ profile.intro }}</p>
                    <p>{{ profile.goal }}</p>
                    <p class="tagline">{{ profile.tagline }}</p>
                    <a href="#projects" class="button">Explore Projects</a>
                </div>

                <div class="glass-panel hero-photo-card">
                    <img :src="profile.photo" :alt="profile.name" class="avatar" />
                    <span class="status-pill">Open to learn & build</span>
                </div>
            </section>

            <!-- About & Academic Bento Grid -->
            <section id="about" class="bento-about">
                <div class="glass-panel panel-pad about-main">
                    <h2 class="section-title">About Me</h2>
                    <p v-for="text in aboutParagraphs" :key="text">{{ text }}</p>
                    <div class="academic-box">
                        <h3>Academic Background</h3>
                        <p>{{ academic }}</p>
                    </div>
                </div>

                <div class="side-stack">
                    <div class="glass-panel panel-pad">
                        <h3>Hobbies & Interests</h3>
                        <ul>
                            <li v-for="item in hobbies" :key="item">{{ item }}</li>
                        </ul>
                    </div>
                    <div class="glass-panel panel-pad">
                        <h3>My Goals</h3>
                        <ul>
                            <li v-for="item in goals" :key="item">{{ item }}</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Projects -->
            <section id="projects" class="section">
                <h2 class="section-title center">My Projects</h2>
                <p v-if="projects.length === 0" class="empty">No projects have been added yet.</p>
                <div v-else class="grid">
                    <article v-for="project in projects" :key="project.id" class="glass-panel card">
                        <span class="badge">{{ project.category }}</span>
                        <h3>{{ project.title }}</h3>
                        <p>{{ project.description }}</p>
                        <a v-if="project.project_url" :href="project.project_url" target="_blank" rel="noopener" class="link">
                            View project →
                        </a>
                    </article>
                </div>
            </section>

            <!-- Skills -->
            <section id="skills" class="section">
                <h2 class="section-title center">My Skills</h2>
                <div class="grid skills-grid">
                    <article v-for="skill in skills" :key="skill.name" class="glass-panel card">
                        <h3>{{ skill.name }}</h3>
                        <p>{{ skill.description }}</p>
                    </article>
                </div>
            </section>

            <footer class="footer">&copy; {{ new Date().getFullYear() }} {{ profile.name }}</footer>
        </main>

        <!-- Floating Bottom Glass Dock -->
        <nav class="floating-dock" aria-label="Primary navigation">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#projects">Projects</a>
            <a href="#skills">Skills</a>
            <a href="/login" class="dock-cta">Login</a>
        </nav>
    </div>
</template>

<style scoped>
.portfolio {
    position: relative;
    min-height: 100vh;
    background: #0a0c09;
    color: #e8ede2;
    font-family: Inter, ui-sans-serif, system-ui, -apple-system, sans-serif;
    scroll-behavior: smooth;
    overflow-x: hidden;
    padding-bottom: 5.5rem;
}

.ambient-bg {
    position: fixed;
    inset: 0;
    pointer-events: none;
    z-index: 0;
    overflow: hidden;
}
.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(110px);
}
.orb-1 {
    top: -120px;
    right: 5%;
    width: 440px;
    height: 440px;
    background: rgba(45, 63, 14, 0.78);
}
.orb-2 {
    top: 40%;
    left: -120px;
    width: 420px;
    height: 420px;
    background: rgba(140, 179, 29, 0.16);
}
.orb-3 {
    bottom: -100px;
    right: 20%;
    width: 400px;
    height: 400px;
    background: rgba(45, 63, 14, 0.6);
}

.container {
    position: relative;
    z-index: 1;
    max-width: 1080px;
    margin: 0 auto;
    padding: 2.5rem 1.25rem 1rem;
}

.glass-panel {
    border: 1px solid rgba(140, 179, 29, 0.22);
    border-radius: 24px;
    background: rgba(27, 31, 26, 0.52);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.42);
    transition: border-color 0.2s ease;
}
.glass-panel:hover {
    border-color: rgba(140, 179, 29, 0.48);
}

.bento-hero {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.25rem;
    margin-bottom: 1.5rem;
}
.hero-main {
    padding: 2.5rem;
}
.hero-photo-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 1.25rem;
    padding: 2rem;
}
.avatar {
    width: 210px;
    height: 210px;
    border-radius: 28px;
    object-fit: cover;
    border: 3px solid rgba(140, 179, 29, 0.8);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
}
.status-pill {
    padding: 0.35rem 0.9rem;
    border-radius: 999px;
    border: 1px solid rgba(140, 179, 29, 0.35);
    background: rgba(45, 63, 14, 0.55);
    color: #8cb31d;
    font-size: 0.78rem;
    font-weight: 600;
}
.eyebrow {
    display: inline-block;
    margin-bottom: 0.75rem;
    padding: 0.25rem 0.75rem;
    border-radius: 999px;
    border: 1px solid rgba(140, 179, 29, 0.35);
    background: rgba(45, 63, 14, 0.55);
    color: #8cb31d;
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}
.hero-main h1 {
    font-size: clamp(2rem, 5vw, 2.75rem);
    font-weight: 800;
    line-height: 1.15;
    color: #ffffff;
}
.hero-main h2 {
    margin: 0.5rem 0 1.25rem;
    font-size: clamp(1.1rem, 3vw, 1.35rem);
    font-weight: 600;
    color: #8cb31d;
}
.hero-main p {
    margin-bottom: 0.85rem;
    line-height: 1.7;
    color: #b5bfae;
}
.tagline {
    font-weight: 600;
    color: #e8ede2 !important;
}
.button {
    display: inline-block;
    margin-top: 0.65rem;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    background: #8cb31d;
    color: #0a0c09;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 4px 16px rgba(140, 179, 29, 0.3);
}

.bento-about {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.25rem;
    margin-bottom: 2.5rem;
}
.side-stack {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}
.panel-pad {
    padding: 1.75rem;
}
.panel-pad p {
    margin-top: 0.75rem;
    line-height: 1.7;
    color: #b5bfae;
}
.panel-pad ul {
    margin-top: 0.75rem;
    padding-left: 1.2rem;
    line-height: 1.85;
    color: #c7d1bf;
}
.academic-box {
    margin-top: 1.25rem;
    padding: 1.15rem;
    border-radius: 16px;
    border: 1px solid rgba(140, 179, 29, 0.2);
    background: rgba(10, 12, 9, 0.45);
}

.section {
    margin-bottom: 2.75rem;
}
.section-title {
    margin-bottom: 1.25rem;
    font-size: 1.65rem;
    font-weight: 700;
    color: #ffffff;
}
.center {
    text-align: center;
}
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 1.25rem;
}
.skills-grid {
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
}
.card {
    padding: 1.5rem;
}
.card h3 {
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
    font-weight: 600;
    color: #ffffff;
}
.card p {
    line-height: 1.6;
    color: #b5bfae;
    font-size: 0.92rem;
}
.badge {
    display: inline-block;
    margin-bottom: 0.7rem;
    padding: 0.2rem 0.7rem;
    border: 1px solid rgba(140, 179, 29, 0.35);
    border-radius: 999px;
    background: rgba(45, 63, 14, 0.6);
    color: #8cb31d;
    font-size: 0.75rem;
    font-weight: 600;
}
.link {
    display: inline-block;
    margin-top: 0.85rem;
    color: #8cb31d;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
}
.empty {
    text-align: center;
    color: #a8b3a0;
}
.footer {
    margin-top: 1.5rem;
    text-align: center;
    color: #a8b3a0;
    font-size: 0.88rem;
}

.floating-dock {
    position: fixed;
    bottom: 1.25rem;
    left: 50%;
    transform: translateX(-50%);
    z-index: 30;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 0.6rem;
    border-radius: 999px;
    border: 1px solid rgba(140, 179, 29, 0.32);
    background: rgba(10, 12, 9, 0.72);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.55);
}
.floating-dock a {
    padding: 0.45rem 0.9rem;
    border-radius: 999px;
    color: #c7d1bf;
    font-size: 0.84rem;
    font-weight: 500;
    text-decoration: none;
    transition: background 0.2s ease, color 0.2s ease;
}
.floating-dock a:hover {
    background: rgba(45, 63, 14, 0.55);
    color: #8cb31d;
}
.floating-dock .dock-cta {
    background: #8cb31d;
    color: #0a0c09;
    font-weight: 700;
}
.floating-dock .dock-cta:hover {
    background: #9ec724;
    color: #0a0c09;
}

@media (min-width: 820px) {
    .bento-hero {
        grid-template-columns: 1.7fr 1fr;
    }
    .bento-about {
        grid-template-columns: 1.4fr 1fr;
    }
}
</style>