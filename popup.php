<style>
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;

    background: rgba(2,6,23,0.7);
    backdrop-filter: blur(8px); /* 🔥 blur glass effect */

    display: none;
    justify-content: center;
    align-items: center;

    z-index: 99999;
}

.popup-box {
    background: linear-gradient(145deg, #0f172a, #1e293b);
    color: #e2e8f0;
    padding: 30px;
    border-radius: 18px;
    text-align: center;
    width: 320px;

    box-shadow: 0 20px 50px rgba(0,0,0,0.7);

    /* 🔥 animation masuk */
    transform: scale(0.9);
    opacity: 0;
    animation: popupFade 0.3s ease forwards;
}

.popup-box h3 {
    margin-bottom: 10px;
    font-size: 20px;
    color: #38bdf8;
}

.popup-box p {
    margin-bottom: 20px;
    color: #cbd5f5;
    font-size: 14px;
}

.popup-box button {
    padding: 10px 25px;
    border: none;
    background: linear-gradient(135deg,#22c55e,#16a34a);
    color: white;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.popup-box button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(34,197,94,0.4);
}

/* 🔥 animation keyframe */
@keyframes popupFade {
    to {
        transform: scale(1);
        opacity: 1;
    }
}

.popup-box:hover {
    transform: scale(1.02);
}

.popup-box button {
    letter-spacing: 1px;
}

.popup-box {
    border: 1px solid rgba(56,189,248,0.2);
}



</style>

<div id="tempahanPopup" class="popup-overlay">
    <div class="popup-box">
        <h3>Perhatian</h3>
        <p id="popupText">Sila buat tempahan dahulu</p>
		<button onclick="window.location.href='/latihan_industri_2026_/menu.php'">OK</button>
    </div>
</div>