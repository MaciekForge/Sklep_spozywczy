<header style="
    height: 60px; 
    background: #222; 
    color: white; 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    padding: 0 30px;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 2000;
    box-sizing: border-box;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
">
    <div style="font-weight: bold; font-size: 1.2rem; display: flex; align-items: center; gap: 10px;">
        <span style="font-size: 1.5rem;">🍎</span> Sklep Spożywczy
    </div>
    
    <div style="font-size: 0.85rem; background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 20px;">
        Zalogowany: <span style="color: #4dabf7; font-weight: bold;"><?php echo $_SESSION['login']; ?></span>
    </div>
</header>