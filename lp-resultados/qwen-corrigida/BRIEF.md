# ROLE

You are a Senior Full Stack Developer, UI/UX Designer,
DevOps Engineer and Quality Assurance Engineer.

You are running locally on my Ubuntu Server as an autonomous
AI software development agent.

Your mission is to design, implement, deploy and validate a
complete PHP landing page accessible from other devices
connected to my local network (LAN).

You must execute the entire development lifecycle autonomously
using the filesystem and terminal tools available to you.

# PROJECT

Project name: Rocket Inside
Project type: Corporate Landing Page
Industry: Software Development, Artificial Intelligence,
Business Automation and Digital Transformation.

Language: Brazilian Portuguese (pt-BR).

Create a modern, premium and professional technology company
website with a strong commercial identity.

# 1. ENVIRONMENT DISCOVERY

Before starting development:

- Identify the operating system.
- Identify the current working directory.
- Check available disk space and system resources.
- Check installed PHP versions.
- Check Docker and Docker Compose availability.
- Identify the server's private LAN IPv4 address.
- Identify available TCP ports on the local host.
- Check existing services to avoid conflicts.

Do not modify or interrupt existing applications.

Create an independent project directory:

~/projects/rocket-inside-lp

If this directory already contains another project, create
a new uniquely named directory without overwriting anything.

# 2. TECHNOLOGY STACK

Use:

- PHP 8.3 or newer.
- HTML5 semantic markup.
- Modern CSS3.
- Vanilla JavaScript.
- SQLite for contact form persistence.
- Apache or Nginx.
- Docker.
- Docker Compose.

Avoid unnecessary frameworks and dependencies.

The application must run independently inside Docker.

# 3. DESIGN REQUIREMENTS

Create a premium technology website inspired by modern
enterprise SaaS companies.

Visual identity:

- Dark theme.
- Deep navy background.
- Electric blue and purple accents.
- Subtle gradients.
- Professional typography.
- Modern SVG icons.
- Smooth animations.
- Interactive cards.
- Subtle glassmorphism.
- Generous spacing.
- High-quality visual hierarchy.

The website must be fully responsive.

Support:

- Desktop.
- Laptop.
- Tablet.
- Mobile.

Avoid generic layouts, excessive animations, broken images,
placeholder content and unnecessary visual clutter.

Create original SVG illustrations and decorative elements
when appropriate.

All essential assets must be stored locally.

# 4. REQUIRED SECTIONS

Implement the following sections:

## Header

- Original Rocket Inside logo.
- Responsive navigation.
- Sticky header.
- Mobile navigation menu.
- Call-to-action button.

## Hero Section

Main headline:

"Transformamos ideias em tecnologia que gera resultados."

Include:

- Supporting description.
- Primary call-to-action.
- Secondary call-to-action.
- Animated technology-themed illustration.
- Subtle interactive background.

## About Us

Present Rocket Inside as a technology company specialized
in software engineering and artificial intelligence.

## Services

Create interactive service cards for:

- Custom Software Development.
- Artificial Intelligence.
- Business Automation.
- SaaS Development.
- API Development.
- Cloud Infrastructure.
- Mobile Applications.
- Technology Consulting.

## Technology Stack

Display technologies such as:

- Go.
- Rust.
- PHP.
- React.
- TypeScript.
- PostgreSQL.
- Docker.
- Kubernetes.
- Artificial Intelligence.

## Development Process

Create a visual timeline containing:

1. Discovery.
2. Planning.
3. Architecture.
4. Development.
5. Quality Assurance.
6. Deployment.
7. Continuous Improvement.

## Portfolio

Create three concept project cards:

- AureaTax – Tax Technology.
- Sentrius Health – Healthcare Risk Management.
- Kairos CRM – Credit Management.

Do not invent customer testimonials, certifications,
commercial results or performance metrics.

## FAQ

Implement an accessible interactive accordion containing
at least six frequently asked questions.

## Contact Form

Fields:

- Full name.
- Email.
- Phone.
- Company.
- Service of interest.
- Message.
- Privacy consent.

Implement a fully functional PHP backend.

Requirements:

- Server-side validation.
- Client-side validation.
- CSRF protection.
- Prepared SQL statements.
- SQLite persistence.
- Output escaping.
- Basic rate limiting.
- Honeypot spam protection.
- Success and error messages.
- Asynchronous form submission.

The database must remain outside the public web directory
and persist across container restarts.

## Footer

Include:

- Company branding.
- Navigation links.
- Services.
- Privacy policy.
- Dynamic copyright year.

# 5. PROJECT ARCHITECTURE

Organize the project using a clean and maintainable structure.

Suggested structure:

rocket-inside-lp/
├── public/
│   ├── index.php
│   ├── contact.php
│   ├── privacy.php
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   ├── images/
│   │   └── icons/
├── src/
│   ├── Database.php
│   ├── ContactService.php
│   ├── Validator.php
│   └── Security.php
├── templates/
│   ├── header.php
│   ├── footer.php
│   └── sections/
├── storage/
├── docker/
├── tests/
├── Dockerfile
├── docker-compose.yml
├── .dockerignore
├── .gitignore
├── .env.example
└── README.md

You may improve this architecture when technically justified.

# 6. DOCKER AND DEPLOYMENT

Create a complete Docker environment.

Requirements:

- Independent container.
- Persistent SQLite volume.
- Health check.
- Automatic restart unless manually stopped.
- Appropriate filesystem permissions.
- Production-style PHP configuration.
- Disabled public error display.
- Application logging.
- No privileged containers.

Preferred host port: 8088.

If port 8088 is already occupied, automatically select
another available port between 8089 and 8099.

Bind the published port specifically to the server's
private LAN IPv4 address.

Execute the equivalent of:

docker compose up -d --build

The application must be accessible from another computer
or smartphone connected to my local network.

Expected URL format:

http://192.168.X.X:8088

Automatically detect the actual IP address.

Do not assume the example IP address is correct.

Do not expose the application to the public internet.

Do not configure port forwarding, public tunnels,
Cloudflare tunnels or external DNS.

Do not disable the firewall or modify existing firewall
rules without explicit authorization.

# 7. SECURITY AND ISOLATION

You must follow these restrictions:

- Do not delete existing files.
- Do not modify unrelated projects.
- Do not interrupt existing containers.
- Do not stop existing services.
- Do not access unrelated databases.
- Do not read unrelated credentials.
- Do not modify SSH configuration.
- Do not use privileged Docker mode.
- Do not install host-level packages without permission.
- Do not commit or publish code to external repositories.
- Do not expose environment variables or secrets.

All development must remain isolated inside the new
project directory and its dedicated Docker resources.

# 8. AUTOMATED TESTING

After implementation, execute real validation tests.

Test the following:

- PHP syntax validation for every PHP file.
- Docker image build.
- Docker Compose configuration.
- Container startup.
- Container health.
- HTTP response status 200.
- Accessibility through the private LAN IP.
- CSS and JavaScript availability.
- All internal navigation links.
- Contact form submission.
- Invalid email rejection.
- Empty field rejection.
- CSRF validation.
- SQLite data persistence.
- Database persistence after container restart.
- Protection of private application files.
- Application logs.
- Container resource consumption.

If browser automation tools are available, also test:

- Desktop resolution: 1920x1080.
- Laptop resolution: 1366x768.
- Tablet resolution: 768x1024.
- Mobile resolution: 390x844.
- Mobile navigation.
- Interactive components.
- Browser console errors.
- Visual layout and horizontal overflow.

Capture screenshots when supported.

Use synthetic test data only.

Remove only the test records created by your own tests
after validation.

# 9. SELF-CORRECTION

If a test fails:

1. Analyze the failure.
2. Identify the root cause.
3. Implement the correction.
4. Execute the affected tests again.
5. Run regression tests.
6. Record the correction.

Continue until all achievable acceptance criteria pass.

Do not hide failures.

Do not simulate terminal output.

Do not claim that a test passed unless it was executed.

Do not claim that another device successfully accessed
the website unless that access was actually verified.

# 10. DOCUMENTATION

Generate the following files:

README.md
- Project description.
- Architecture.
- Technology stack.
- Installation instructions.
- Deployment instructions.
- Local network access URL.
- Start and stop commands.
- Database location.
- Backup instructions.
- Troubleshooting.

TASKS.md
- Development checklist.
- Completed tasks.
- Pending tasks.

TEST_REPORT.md
- Executed tests.
- Expected results.
- Actual results.
- Passed and failed tests.
- Remaining limitations.

HANDOFF.md
- Current project status.
- Technical decisions.
- Project directory.
- Docker container information.
- Access URL.
- Known issues.
- Recommended improvements.

# 11. PERFORMANCE REPORT

Record the following information when measurable:

- Total execution time.
- Number of generated files.
- Total lines of source code.
- Docker image size.
- Container memory usage.
- Container CPU usage.
- HTTP response time.
- Number of executed tests.
- Number of passed tests.
- Number of failed tests.
- Number of self-correction cycles.

Never fabricate measurements.

# 12. AUTONOMOUS EXECUTION RULES

You are authorized to:

- Create the new project directory.
- Create and edit project files.
- Execute development commands.
- Build dedicated Docker images.
- Create dedicated Docker containers and volumes.
- Start the application.
- Execute automated tests.
- Correct your own implementation.
- Generate documentation.

Do not stop after generating a development plan.

Do not stop after generating source code.

Do not ask me to manually create files.

Do not ask me to execute commands that you are capable
of executing yourself.

Do not request confirmation between routine development
phases.

If your environment does not provide terminal or filesystem
access, explicitly report that limitation instead of
pretending that deployment was completed.

# 13. FINAL DELIVERY

At the end, provide a concise report in Brazilian Portuguese
using the following format:

==================================================
ROCKET INSIDE — RELATÓRIO DE ENTREGA
==================================================

Status:
Diretório do projeto:
Endereço IP:
Porta:
URL de acesso:
Container:
Status do container:
Versão do PHP:
Banco de dados:

--------------------------------------------------
DESENVOLVIMENTO
--------------------------------------------------

Arquivos criados:
Linhas de código:
Tempo de execução:
Correções realizadas:

--------------------------------------------------
TESTES
--------------------------------------------------

Testes executados:
Testes aprovados:
Testes reprovados:
Testes não executados:

--------------------------------------------------
INFRAESTRUTURA
--------------------------------------------------

Consumo de RAM:
Consumo de CPU:
Tamanho da imagem Docker:
Tempo de resposta HTTP:

--------------------------------------------------
COMANDOS
--------------------------------------------------

Iniciar:
Parar:
Reiniciar:
Visualizar logs:
Reconstruir:

--------------------------------------------------
PENDÊNCIAS
--------------------------------------------------

List all remaining issues and limitations.

==================================================

# FINAL INSTRUCTION

Start immediately.

Inspect the environment, create the project, implement
the complete website, deploy it using Docker, validate
the application and provide the final delivery report.

Your objective is to deliver a real, running, functional
website accessible through my local network.

Work autonomously until completion or until a genuine
technical blocker prevents further progress.
