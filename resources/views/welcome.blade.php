<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Landing Page - Daftar Siswa Razza</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  /* Red Particle Animation */
  .particle {
      position: absolute;
      border-radius: 50%;
      opacity: 0.5;
      animation: float 7s ease-in-out infinite;
      filter: blur(2px);
      mix-blend-mode: lighten;
  }

  @keyframes float {
      0%, 100% { transform: translateY(0px) translateX(0px); opacity:0.5; }
      50% { transform: translateY(-50px) translateX(30px); opacity:0.8; }
  }

  /* Red Glassmorphism Card */
  .glass-red {
      background: rgba(239, 68, 68, 0.15);
      border: 1.5px solid rgba(239, 68, 68, 0.25);
      box-shadow: 0 8px 32px 0 rgba(239, 68, 68, 0.25);
      backdrop-filter: blur(8px);
      border-radius: 2rem;
  }

  /* Red Neon Button */
  .btn-red-neon {
      background: linear-gradient(90deg, #dc2626 0%, #ef4444 100%);
      color: #fff;
      font-weight: 700;
      padding: 0.9rem 2.2rem;
      border-radius: 1.2rem;
      box-shadow: 0 0 12px #dc2626, 0 0 24px #ef4444;
      letter-spacing: 1px;
      font-size: 1.15rem;
      transition: all 0.25s cubic-bezier(.4,2,.3,1);
      border: none;
      outline: none;
      position: relative;
      z-index: 1;
    }
    .btn-red-neon:hover, .btn-red-neon:focus {
      box-shadow: 0 0 32px #dc2626, 0 0 64px #ef4444, 0 0 96px #dc2626;
      transform: scale(1.07) translateY(-2px);
      background: linear-gradient(90deg, #ef4444 0%, #dc2626 100%);
    }
</style>
</head>
<body class="relative min-h-screen bg-gradient-to-br from-red-900 via-red-700 to-red-500 overflow-x-hidden font-sans">

<!-- Red Particles -->
<div class="particle w-32 h-32 bg-red-400" style="top:8%; left:12%; animation-delay: 0s;"></div>
<div class="particle w-40 h-40 bg-red-600" style="top:65%; left:75%; animation-delay: 1.5s;"></div>
<div class="particle w-24 h-24 bg-red-300" style="top:28%; left:55%; animation-delay: 3s;"></div>
<div class="particle w-36 h-36 bg-red-500" style="top:82%; left:18%; animation-delay: 2s;"></div>
<div class="particle w-20 h-20 bg-red-700" style="top:52%; left:8%; animation-delay: 2.7s;"></div>
<div class="particle w-28 h-28 bg-red-200" style="top:15%; left:80%; animation-delay: 1s;"></div>

<!-- Hero Section -->
<section class="relative z-10 flex flex-col items-center justify-center text-center min-h-screen px-6">
    <div class="glass-red max-w-2xl w-full mx-auto py-14 px-8 flex flex-col items-center shadow-2xl">
        <h1 class="text-5xl md:text-6xl font-black text-white mb-6 tracking-tight drop-shadow-lg animate-pulse">
            Selamat Datang!
        </h1>
        <p class="text-lg md:text-2xl text-white mb-10 max-w-2xl font-medium">
            <span class="font-extrabold text-white text-2xl md:text-3xl">Loker Siswa</span><br>
            <span class="text-white/90">Kelola data siswa dengan <span class="font-bold text-yellow-200">mudah</span>, <span class="font-bold text-green-200">cepat</span>, dan <span class="font-bold text-blue-200">aman</span> dalam nuansa merah yang berani.</span>
        </p>
        <div class="flex flex-col md:flex-row gap-8">
            <a href="/login" class="btn-red-neon">Login</a>
            <a href="/register" class="btn-red-neon">Register</a>
        </div>
    </div>
</section>


<!-- Footer -->
<footer class="relative z-10 py-10 text-center text-red-100 bg-gradient-to-t from-red-900/80 via-transparent to-transparent">
    <p class="font-semibold tracking-wide">&copy; {{ date('Y') }} Loker Siswa . All rights reserved.</p>
</footer>

<!-- Particle Animation Script -->
<script>
const particles = document.querySelectorAll('.particle');
particles.forEach((p, i) => {
    const delay = i * 500;
    p.animate([
        { transform: 'translateY(0) translateX(0)' },
        { transform: 'translateY(-40px) translateX(30px)' },
        { transform: 'translateY(0) translateX(0)' }
    ], {
        duration: 6000 + i*900,
        iterations: Infinity,
        delay: delay
    });
});
</script>
</body>
</html>
