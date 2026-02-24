(() => {
  // Kleine vuurwerk-animatie bij een muisklik.
  // We tekenen stipjes die vanuit het klikpunt naar buiten vliegen.
  const ease = (func) => {
    // Deze functie maakt een 'ease' functie aan, die bepaalt hoe snel de stipjes bewegen.
    switch (func) {
      case 'ease-in':
        return t => t * t;
      case 'ease-out':
        return t => t * (2 - t);
      case 'ease-in-out':
        return t => t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t;
      default:
        return t => t;
    }
  };

  // We maken een onzichtbaar tekenvel (canvas) over de hele pagina.
  const canvas = document.createElement('canvas');
  canvas.style.position = 'absolute';
  canvas.style.top = '0';
  canvas.style.left = '0';
  canvas.style.width = '100%';
  canvas.style.height = '100%';
  canvas.style.pointerEvents = 'none';
  canvas.style.userSelect = 'none';
  canvas.style.zIndex = '9999';
  document.body.appendChild(canvas);

  // We halen de tekencontext (ctx) op, die we gebruiken om op het canvas te tekenen.
  const ctx = canvas.getContext('2d');
  let width, height;
  let sparks = [];

  // Zorg dat het canvas altijd even groot is als het scherm.
  function resize() {
    width = window.innerWidth;
    height = window.innerHeight;
    canvas.width = width;
    canvas.height = height;
  }
  window.addEventListener('resize', resize);
  resize();

  // Hulpfunctie: geef een willekeurig getal tussen min en max.
  function randomRange(min, max) {
    return Math.random() * (max - min) + min;
  }

  // Maak meerdere vonkjes op de plek waar je klikt.
  function createSpark(x, y) {
    const sparkCount = 10;
    const sparkRadius = 15;
    const duration = 400;
    const extraScale = 1.0;
    const sparkColor = '#d8aa13';

    // We maken een aantal vonkjes aan, met willekeurige eigenschappen.
    for (let i = 0; i < sparkCount; i++) {
      sparks.push({
        x,
        y,
        angle: Math.random() * 2 * Math.PI,
        radius: sparkRadius,
        size: randomRange(1, 3),
        color: sparkColor,
        startTime: performance.now(),
        duration,
        extraScale,
      });
    }
  }

  // Teken alle vonkjes en laat ze bewegen.
  function draw() {
    // We wissen het canvas schoon.
    ctx.clearRect(0, 0, width, height);
    const now = performance.now();
    sparks = sparks.filter(spark => {
      const elapsed = now - spark.startTime;
      if (elapsed > spark.duration) return false;
      const progress = elapsed / spark.duration;
      const easeOut = ease('ease-out')(progress);
      const distance = easeOut * spark.radius * spark.extraScale;
      const x = spark.x + Math.cos(spark.angle) * distance;
      const y = spark.y + Math.sin(spark.angle) * distance;
      // We tekenen een cirkel op de plek van het vonkje.
      ctx.beginPath();
      ctx.arc(x, y, spark.size, 0, 2 * Math.PI);
      ctx.fillStyle = spark.color;
      ctx.fill();
      return true;
    });
    // We vragen de browser om de draw functie nog een keer aan te roepen.
    requestAnimationFrame(draw);
  }

  // Als je klikt, maken we vonkjes op die plek.
  document.addEventListener('click', e => {
    createSpark(e.clientX, e.clientY);
  });

  draw();
})();
