<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lux Astralis - Trabalhos Espirituais Luciferianos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --dark-bg: #0a0a0a;
            --blood-red: #8b0000;
            --crimson: #dc143c;
            --gold: #d4af37;
            --dark-red: #4a0000;
        }
        
        body {
            background: linear-gradient(135deg, #000000 0%, #1a0000 100%);
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        /* Header e Navegação */
        .navbar {
            background: rgba(0,0,0,0.95) !important;
            border-bottom: 2px solid var(--blood-red);
            backdrop-filter: blur(10px);
            z-index: 1000;
        }
        
        .navbar-brand {
            color: var(--gold) !important;
            font-size: 1.8rem;
            font-weight: bold;
            text-shadow: 0 0 10px rgba(220,20,60,0.5);
        }
        
        .nav-link {
            color: #e0e0e0 !important;
            transition: all 0.3s;
        }
        
        .nav-link:hover {
            color: var(--crimson) !important;
            transform: translateY(-2px);
        }
        
        /* Carousel/Slideshow */
        .carousel-container {
            margin-top: 76px;
            position: relative;
        }
        
        .carousel {
            box-shadow: 0 0 30px rgba(139,0,0,0.3);
        }
        
        .carousel-inner {
            max-height: 90vh;
        }
        
        .carousel-item {
            height: 90vh;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .carousel-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.6), rgba(139,0,0,0.3));
        }
        
        .carousel-caption {
            bottom: 20%;
            z-index: 2;
            animation: fadeInUp 1s;
        }
        
        .carousel-caption h3 {
            font-size: 3rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .carousel-caption p {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
        }
        
        .carousel-control-prev,
        .carousel-control-next {
            width: 5%;
            opacity: 0.7;
            transition: all 0.3s;
        }
        
        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            opacity: 1;
            background: rgba(0,0,0,0.3);
        }
        
        .carousel-indicators button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin: 0 8px;
            background-color: var(--gold);
        }
        
        .carousel-indicators button.active {
            background-color: var(--crimson);
            transform: scale(1.2);
        }
        
        /* Cards de Serviços */
        .service-card {
            background: rgba(0,0,0,0.8);
            border: 1px solid var(--blood-red);
            border-radius: 15px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 0 30px rgba(139,0,0,0.3);
            border-color: var(--crimson);
        }
        
        .service-icon {
            font-size: 3rem;
            color: var(--crimson);
            margin-bottom: 1rem;
        }
        
        /* Formulário */
        .contact-form {
            background: rgba(0,0,0,0.85);
            padding: 2rem;
            border-radius: 15px;
            border: 1px solid var(--blood-red);
        }
        
        .form-control, .form-select {
            background: rgba(0,0,0,0.7);
            border: 1px solid var(--blood-red);
            color: white;
        }
        
        .form-control:focus, .form-select:focus {
            background: rgba(0,0,0,0.9);
            border-color: var(--crimson);
            box-shadow: 0 0 10px rgba(220,20,60,0.3);
            color: white;
        }
        
        .btn-crimson {
            background: linear-gradient(45deg, var(--blood-red), var(--crimson));
            color: white;
            border: none;
            padding: 12px 30px;
            transition: all 0.3s;
        }
        
        .btn-crimson:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px rgba(220,20,60,0.5);
        }
        
        /* Animações */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        .fade-in {
            animation: fadeInUp 0.8s ease-out;
        }
        
        /* Rodapé */
        footer {
            background: rgba(0,0,0,0.95);
            border-top: 2px solid var(--blood-red);
            padding: 2rem 0;
            margin-top: 3rem;
        }
        
        /* Elementos decorativos */
        .pentagram {
            position: fixed;
            bottom: 20px;
            right: 20px;
            opacity: 0.3;
            font-size: 60px;
            pointer-events: none;
            z-index: 1000;
        }
        
        /* Alertas */
        .alert-custom {
            background: rgba(139,0,0,0.9);
            border: 1px solid var(--crimson);
            color: white;
            border-radius: 10px;
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1a1a1a;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--blood-red);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--crimson);
        }
        
        /* Botão flutuante do carousel */
        .carousel-cta {
            display: inline-block;
            animation: pulse 2s infinite;
        }
    </style>
</head>
<body>

<?php
// Configuração de email
$mail_sent = false;
$mail_error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    $whatsapp = htmlspecialchars($_POST['whatsapp']);
    $servico = htmlspecialchars($_POST['servico']);
    $mensagem = htmlspecialchars($_POST['mensagem']);
    
    // Validação básica
    if (!empty($nome) && !empty($email) && !empty($mensagem)) {
        $to = "contato@luxastralis.com"; // Altere para seu email
        $subject = "Novo Trabalho Espiritual - $servico";
        $body = "Nome: $nome\n";
        $body .= "Email: $email\n";
        $body .= "WhatsApp: $whatsapp\n";
        $body .= "Serviço: $servico\n\n";
        $body .= "Mensagem:\n$mensagem";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        
        // Simulação de envio (em produção, configure SMTP)
        // mail($to, $subject, $body, $headers);
        $mail_sent = true;
    } else {
        $mail_error = true;
    }
}
?>

<!-- Navegação -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-crown"></i> Lux Astralis
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#home">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#sobre">Sobre</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#servicos">Serviços</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contato">Contato</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Carousel Rotativo -->
<div id="mainCarousel" class="carousel slide carousel-container" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active" style="background-image: url('https://images.unsplash.com/photo-1532767153582-b1a0e5145009?ixlib=rb-4.0.3&w=1600&h=900&fit=crop');">
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                <h3><i class="fas fa-crown"></i> Lux Astralis</h3>
                <p class="lead">Sabedoria Ancestral para Transformação Interior</p>
                <a href="#contato" class="btn btn-crimson btn-lg carousel-cta">
                    <i class="fas fa-hand-sparkles"></i> Inicie sua Jornada
                </a>
            </div>
        </div>
        <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&w=1600&h=900&fit=crop');">
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                <h3><i class="fas fa-eye"></i> Abertura de Caminhos</h3>
                <p class="lead">Remova bloqueios e atraia prosperidade</p>
                <a href="#servicos" class="btn btn-crimson btn-lg">
                    <i class="fas fa-magic"></i> Conheça os Rituais
                </a>
            </div>
        </div>
        <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1519681393784-d120267933ba?ixlib=rb-4.0.3&w=1600&h=900&fit=crop');">
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                <h3><i class="fas fa-heart"></i> Amor e União</h3>
                <p class="lead">Fortaleça relacionamentos com rituais sagrados</p>
                <a href="#servicos" class="btn btn-crimson btn-lg">
                    <i class="fas fa-heartbeat"></i> Transforme seu Amor
                </a>
            </div>
        </div>
        <div class="carousel-item" style="background-image: url('https://images.unsplash.com/photo-1508672019048-805c876b67e2?ixlib=rb-4.0.3&w=1600&h=900&fit=crop');">
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100">
                <h3><i class="fas fa-chart-line"></i> Prosperidade</h3>
                <p class="lead">Atraia abundância e sucesso financeiro</p>
                <a href="#contato" class="btn btn-crimson btn-lg">
                    <i class="fas fa-coins"></i> Manifeste Riqueza
                </a>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Próximo</span>
    </button>
</div>

<!-- Sobre -->
<section id="sobre" class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 fade-in">
                <h2 class="mb-4" style="color: var(--crimson);">
                    <i class="fas fa-feather-alt"></i> A Chama da Sabedoria
                </h2>
                <p class="lead">Há mais de 15 anos guiando almas em busca de conhecimento e evolução espiritual através dos ensinamentos luciferianos.</p>
                <p>Nossa missão é trazer luz através das sombras, auxiliando na quebra de padrões limitantes e despertando o potencial divino que existe em cada ser. Trabalhamos com rituais sagrados, meditações profundas e conexões com entidades de luz.</p>
                <div class="row mt-4">
                    <div class="col-6">
                        <div class="text-center">
                            <i class="fas fa-star-of-life" style="font-size: 2rem; color: var(--gold);"></i>
                            <h4>+1000</h4>
                            <p>Trabalhos Realizados</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <i class="fas fa-users" style="font-size: 2rem; color: var(--gold);"></i>
                            <h4>+500</h4>
                            <p>Almas Transformadas</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 fade-in">
                <div class="text-center">
                    <i class="fas fa-dragon" style="font-size: 150px; color: var(--blood-red); opacity: 0.7;"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Serviços -->
<section id="servicos" class="py-5" style="background: rgba(0,0,0,0.5);">
    <div class="container">
        <h2 class="text-center mb-5" style="color: var(--crimson);">
            <i class="fas fa-crown"></i> Nossos Trabalhos Espirituais
        </h2>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="service-card p-4 text-center">
                    <i class="fas fa-eye service-icon"></i>
                    <h4>Abertura de Caminhos</h4>
                    <p>Remova bloqueios espirituais e abra as portas para prosperidade e sucesso em todas as áreas da vida.</p>
                    <span class="badge bg-danger">Ritual Poderoso</span>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="service-card p-4 text-center">
                    <i class="fas fa-heart service-icon"></i>
                    <h4>Amor e União</h4>
                    <p>Rituais para atrair amor verdadeiro, fortalecer relacionamentos e harmonizar energias entre casais.</p>
                    <span class="badge bg-danger">Trabalho Amoroso</span>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="service-card p-4 text-center">
                    <i class="fas fa-chart-line service-icon"></i>
                    <h4>Prosperidade Financeira</h4>
                    <p>Aline suas energias com a abundância universal e atraia oportunidades financeiras transformadoras.</p>
                    <span class="badge bg-danger">Ritual de Abundância</span>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="service-card p-4 text-center">
                    <i class="fas fa-shield-alt service-icon"></i>
                    <h4>Proteção Espiritual</h4>
                    <p>Crie um escudo energético contra influências negativas e ataques espirituais.</p>
                    <span class="badge bg-danger">Escudo Lumínico</span>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="service-card p-4 text-center">
                    <i class="fas fa-brain service-icon"></i>
                    <h4>Despertar Interior</h4>
                    <p>Jornada de autoconhecimento e conexão com seu eu superior através de meditações guiadas.</p>
                    <span class="badge bg-danger">Evolução Espiritual</span>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="service-card p-4 text-center">
                    <i class="fas fa-moon service-icon"></i>
                    <h4>Magia Lunar</h4>
                    <p>Rituais sincronizados com as fases da lua para potencializar manifestações e transformações.</p>
                    <span class="badge bg-danger">Ciclos Lunares</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Depoimentos -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5" style="color: var(--crimson);">
            <i class="fas fa-quote-left"></i> O que nossos clientes dizem
        </h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4" style="background: rgba(0,0,0,0.7); border-left: 3px solid var(--crimson);">
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <p class="mt-2">"O trabalho de abertura de caminhos transformou minha vida. Em 3 meses, tudo mudou!"</p>
                    <h6>- Ana Silva</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4" style="background: rgba(0,0,0,0.7); border-left: 3px solid var(--crimson);">
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <p class="mt-2">"Profundo e transformador. A conexão espiritual que alcancei é indescritível."</p>
                    <h6>- Carlos Mendes</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4" style="background: rgba(0,0,0,0.7); border-left: 3px solid var(--crimson);">
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <i class="fas fa-star" style="color: var(--gold);"></i>
                    <p class="mt-2">"Atendimento humanizado e resultados reais. Recomendo a todos que buscam evolução."</p>
                    <h6>- Fernanda Costa</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contato -->
<section id="contato" class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mx-auto">
                <div class="contact-form fade-in">
                    <h3 class="text-center mb-4" style="color: var(--crimson);">
                        <i class="fas fa-envelope"></i> Inicie sua Jornada
                    </h3>
                    
                    <?php if ($mail_sent): ?>
                        <div class="alert alert-custom alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> Mensagem enviada com sucesso! Entraremos em contato em breve.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php elseif ($mail_error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> Por favor, preencha todos os campos obrigatórios.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome Completo *</label>
                            <input type="text" class="form-control" id="nome" name="nome" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="whatsapp" class="form-label">WhatsApp</label>
                            <input type="tel" class="form-control" id="whatsapp" name="whatsapp" placeholder="(00) 00000-0000">
                        </div>
                        <div class="mb-3">
                            <label for="servico" class="form-label">Trabalho de Interesse</label>
                            <select class="form-select" id="servico" name="servico">
                                <option>Abertura de Caminhos</option>
                                <option>Amor e União</option>
                                <option>Prosperidade Financeira</option>
                                <option>Proteção Espiritual</option>
                                <option>Despertar Interior</option>
                                <option>Magia Lunar</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="mensagem" class="form-label">Mensagem *</label>
                            <textarea class="form-control" id="mensagem" name="mensagem" rows="4" required></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" name="send_message" class="btn btn-crimson">
                                <i class="fas fa-paper-plane"></i> Enviar Mensagem
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Rodapé -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5><i class="fas fa-crown"></i> Lux Astralis</h5>
                <p>Trabalhos espirituais com ética, respeito e poder transformador.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Contato</h5>
                <p><i class="fas fa-envelope"></i> contato@luxastralis.com</p>
                <p><i class="fab fa-whatsapp"></i> (11) 99999-9999</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5>Redes Sociais</h5>
                <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-2x"></i></a>
                <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-2x"></i></a>
                <a href="#" class="text-white"><i class="fab fa-youtube fa-2x"></i></a>
            </div>
        </div>
        <hr style="border-color: var(--blood-red);">
        <div class="text-center">
            <p class="mb-0">© 2024 Lux Astralis - Todos os direitos reservados</p>
        </div>
    </div>
</footer>

<div class="pentagram">
    <i class="fas fa-star-of-life"></i>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Smooth scroll para links internos
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Animação ao scroll
    const fadeElements = document.querySelectorAll('.fade-in');
    
    const fadeInObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });
    
    fadeElements.forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'all 0.8s ease-out';
        fadeInObserver.observe(element);
    });
    
    // Pausar carrossel quando mouse estiver sobre ele
    const carousel = document.querySelector('#mainCarousel');
    if (carousel) {
        const bsCarousel = new bootstrap.Carousel(carousel, {
            interval: 5000,
            wrap: true,
            pause: 'hover'
        });
        
        // Adicionar controle de pausa ao passar o mouse
        carousel.addEventListener('mouseenter', () => {
            bsCarousel.pause();
        });
        
        carousel.addEventListener('mouseleave', () => {
            bsCarousel.cycle();
        });
    }
    
    // Tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Efeito de digitação no título do primeiro slide (opcional)
    const firstSlideTitle = document.querySelector('.carousel-item.active .carousel-caption h3');
    if (firstSlideTitle && firstSlideTitle.innerText === 'Lux Astralis') {
        const originalText = firstSlideTitle.innerText;
        firstSlideTitle.innerText = '';
        let i = 0;
        function typeWriter() {
            if (i < originalText.length) {
                firstSlideTitle.innerText += originalText.charAt(i);
                i++;
                setTimeout(typeWriter, 100);
            }
        }
        typeWriter();
    }
    
    // Pré-loader
    window.addEventListener('load', () => {
        document.body.style.opacity = '1';
    });
</script>
</body>
</html>