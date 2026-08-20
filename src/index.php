<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แผนกช่างก่อสร้าง - วิทยาลัยเทคนิคกำแพงเพชร</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    
    <nav class="navbar">
        <div class="nav-logo">
            🏗️ <span>KPTC</span> Civil
        </div>
        <ul class="nav-menu">
            <li><a href="#home" class="active">หน้าแรก</a></li>
            <li><a href="#showcase">ผลงาน 3D</a></li>
            <li><a href="#contact">ติดต่อเรา</a></li>
        </ul>
    </nav>

    <section id="home" class="hero">
        <div class="badge">ภาควิชาโยธาธิการและสถาปัตยกรรม</div>
        <h1 id="college-name">กำลังเชื่อมต่อข้อมูล...</h1>
        <h2 id="dept-name">แผนกช่างก่อสร้าง</h2>
        <p id="dept-desc">กรุณารอสักครู่...</p>
    </section>

    <section id="showcase" class="showcase-container">
        <div class="model-controls">
            <button class="model-btn active" data-target="house">🏠 บ้านพักอาศัย</button>
            <button class="model-btn" data-target="highrise">🏢 อาคารสูง</button>
            <button class="model-btn" data-target="crane">🏗️ เครนก่อสร้าง</button>
        </div>
        <div id="canvas-container">
            <div class="loader" id="loader">กำลังประมวลผล 3D...</div>
        </div>
        <p style="text-align: center; margin-top: 20px; color: var(--text-muted); font-size: 0.95rem;">
            👆 ใช้เมาส์คลิกซ้ายเพื่อหมุน | คลิกขวาเพื่อเลื่อน | เลื่อนลูกกลิ้งเพื่อซูมเข้า-ออก
        </p>
    </section>

    <footer id="contact">
        <p style="font-size: 1.2rem; font-weight: 600; color: var(--primary); margin-bottom: 5px;">แผนกช่างก่อสร้าง (Civil Engineering)</p>
        <p>วิทยาลัยเทคนิคกำแพงเพชร</p>
        <p style="margin-top: 15px; font-size: 0.85rem; color: #94a3b8;">&copy; 2026 All Rights Reserved.</p>
    </footer>

    <script>
        fetch('http://localhost:8081/api/get_info.php')
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    document.getElementById('college-name').innerText = data.college;
                    document.getElementById('dept-name').innerText = data.department;
                    document.getElementById('dept-desc').innerText = data.description;
                }
            })
            .catch(err => {
                document.getElementById('dept-desc').innerText = "เชื่อมต่อ Backend ล้มเหลว โปรดตรวจสอบว่า Backend ทำงานอยู่";
                console.error(err);
            });

        const navLinks = document.querySelectorAll('.nav-menu a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>

    <script type="importmap">
      {
        "imports": {
          "three": "https://unpkg.com/three@0.160.0/build/three.module.js",
          "three/addons/": "https://unpkg.com/three@0.160.0/examples/jsm/"
        }
      }
    </script>
    <script type="module" src="assets/js/app.js"></script>
</body>
</html>