<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แผนกช่างก่อสร้าง - วิทยาลัยเทคนิคกำแพงเพชร</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    
    <!-- เมนูด้านบน -->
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

    <!-- ส่วนหัว (Home) -->
    <section id="home" class="hero">
        <h1 id="college-name">กำลังเชื่อมต่อ Backend...</h1>
        <h2 id="dept-name">แผนกช่างก่อสร้าง</h2>
        <p id="dept-desc">กรุณารอสักครู่...</p>
    </section>

    <!-- ส่วนแสดงโมเดล 3D (Showcase) -->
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
            👆 ใช้เมาส์คลิกซ้ายลากเพื่อหมุน | คลิกขวาลากเพื่อเลื่อน | เลื่อนลูกกลิ้งเพื่อซูมเข้า-ออก
        </p>
    </section>

    <!-- ส่วนท้าย (Contact) -->
    <footer id="contact">
        <p><strong>แผนกช่างก่อสร้าง (Civil Engineering)</strong></p>
        <p>วิทยาลัยเทคนิคกำแพงเพชร</p>
        <p style="margin-top: 15px; font-size: 0.85rem; color: #64748b;">&copy; 2026 All Rights Reserved.</p>
    </footer>

    <!-- Script จัดการหน้าเว็บเบื้องต้น -->
    <script>
        // ดึงข้อมูล API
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

        // ทำให้เมนูเปลี่ยนสีเวลากด
        const navLinks = document.querySelectorAll('.nav-menu a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>

    <!-- นำเข้าไลบรารี 3D -->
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