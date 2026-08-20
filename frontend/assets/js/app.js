import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

const container = document.getElementById('canvas-container');
const loader = document.getElementById('loader');
const scene = new THREE.Scene();
scene.background = new THREE.Color(0xdce5ed);
scene.fog = new THREE.Fog(0xdce5ed, 10, 50);

const camera = new THREE.PerspectiveCamera(50, container.clientWidth / container.clientHeight, 0.1, 1000);
camera.position.set(8, 6, 10);

const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
renderer.setSize(container.clientWidth, container.clientHeight);
renderer.shadowMap.enabled = true;
renderer.shadowMap.type = THREE.PCFSoftShadowMap;
container.appendChild(renderer.domElement);
loader.style.display = 'none';

const houseGroup = new THREE.Group();
const highriseGroup = new THREE.Group();
const craneGroup = new THREE.Group();

const houseBodyGeo = new THREE.BoxGeometry(3, 2.5, 3);
const houseBodyMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc });
const houseBody = new THREE.Mesh(houseBodyGeo, houseBodyMat);
houseBody.position.y = 1.25; houseBody.castShadow = true; houseBody.receiveShadow = true;
houseGroup.add(houseBody);

const roofGeo = new THREE.ConeGeometry(2.5, 1.5, 4);
roofGeo.rotateY(Math.PI / 4);
const roofMat = new THREE.MeshStandardMaterial({ color: 0x6b21a8 });
const roof = new THREE.Mesh(roofGeo, roofMat);
roof.position.y = 3.25; roof.castShadow = true;
houseGroup.add(roof);

const towerGeo = new THREE.BoxGeometry(2.5, 8, 2.5);
const towerMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8 });
const tower = new THREE.Mesh(towerGeo, towerMat);
tower.position.y = 4; tower.castShadow = true; tower.receiveShadow = true;
highriseGroup.add(tower);

for(let i = 0; i < 5; i++) {
    const winGeo = new THREE.BoxGeometry(2.6, 0.8, 2.6);
    const winMat = new THREE.MeshStandardMaterial({ color: 0x38bdf8, emissive: 0x0284c7, emissiveIntensity: 0.5 });
    const windowMesh = new THREE.Mesh(winGeo, winMat);
    windowMesh.position.y = 1.5 + (i * 1.5);
    highriseGroup.add(windowMesh);
}

const craneBaseGeo = new THREE.BoxGeometry(1, 6, 1);
const craneMat = new THREE.MeshStandardMaterial({ color: 0xfbbf24 });
const craneBase = new THREE.Mesh(craneBaseGeo, craneMat);
craneBase.position.y = 3; craneBase.castShadow = true;
craneGroup.add(craneBase);

const craneArmGeo = new THREE.BoxGeometry(7, 0.5, 1);
const craneArm = new THREE.Mesh(craneArmGeo, craneMat);
craneArm.position.set(1.5, 6, 0); craneArm.castShadow = true;
craneGroup.add(craneArm);

const weightGeo = new THREE.BoxGeometry(1, 1, 1);
const weightMat = new THREE.MeshStandardMaterial({ color: 0x475569 });
const weight = new THREE.Mesh(weightGeo, weightMat);
weight.position.set(-1.5, 5.5, 0); weight.castShadow = true;
craneGroup.add(weight);

scene.add(houseGroup); scene.add(highriseGroup); scene.add(craneGroup);
highriseGroup.visible = false; craneGroup.visible = false;

const planeGeo = new THREE.PlaneGeometry(50, 50);
const planeMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8 });
const plane = new THREE.Mesh(planeGeo, planeMat);
plane.rotation.x = -Math.PI / 2; plane.receiveShadow = true;
scene.add(plane);

const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
scene.add(ambientLight);
const dirLight = new THREE.DirectionalLight(0xffffff, 1.2);
dirLight.position.set(10, 15, 10); dirLight.castShadow = true;
dirLight.shadow.mapSize.width = 2048; dirLight.shadow.mapSize.height = 2048;
scene.add(dirLight);

const controls = new OrbitControls(camera, renderer.domElement);
controls.enableDamping = true; controls.dampingFactor = 0.05; controls.maxPolarAngle = Math.PI / 2 - 0.05;

function animate() {
    requestAnimationFrame(animate);
    houseGroup.rotation.y += 0.002; highriseGroup.rotation.y += 0.002; craneGroup.rotation.y += 0.005;
    controls.update(); renderer.render(scene, camera);
}
animate();

window.addEventListener('resize', () => {
    camera.aspect = container.clientWidth / container.clientHeight;
    camera.updateProjectionMatrix(); renderer.setSize(container.clientWidth, container.clientHeight);
});

const buttons = document.querySelectorAll('.model-btn');
buttons.forEach(btn => {
    btn.addEventListener('click', (e) => {
        buttons.forEach(b => b.classList.remove('active'));
        e.target.classList.add('active');
        const targetModel = e.target.getAttribute('data-target');
        houseGroup.visible = false; highriseGroup.visible = false; craneGroup.visible = false;
        if(targetModel === 'house') houseGroup.visible = true;
        if(targetModel === 'highrise') highriseGroup.visible = true;
        if(targetModel === 'crane') craneGroup.visible = true;
    });
});