/*──────────────────────────  script.js  ──────────────────────────*/
/*  limpia un canvas cualquiera (firma o croquis)                  */
function clearCanvas(id) {
  const cv = document.getElementById(id);
  if (!cv) return;

  const ctx = cv.getContext("2d");
  ctx.save();
  ctx.resetTransform
    ? ctx.resetTransform()
    : ctx.setTransform(1, 0, 0, 1, 0, 0);
  ctx.clearRect(0, 0, cv.width, cv.height);
  ctx.restore();
}

/* para los onclick=”clearCanvas('firma1')”*/
window.clearCanvas = clearCanvas;

/*──────────────────────────────────────────────────────────────────*/
document.addEventListener("DOMContentLoaded", () => {
  /*══════════════  FECHA/HORA  ══════════════*/
  const fechaHidden = document.getElementById("fechaHidden");
  const horaHidden = document.getElementById("horaHidden");
  const fechaDisplay = document.getElementById("fechaDisplay");

  const hoy = new Date();
  const meses = [
    "Enero",
    "Febrero",
    "Marzo",
    "Abril",
    "Mayo",
    "Junio",
    "Julio",
    "Agosto",
    "Septiembre",
    "Octubre",
    "Noviembre",
    "Diciembre",
  ];
  fechaHidden.value = hoy.toISOString().split("T")[0];
  horaHidden.value = hoy.toLocaleTimeString([], {
    hour: "2-digit",
    minute: "2-digit",
    hour12: false,
  });
  fechaDisplay.value = `${String(hoy.getDate()).padStart(2, "0")}/${
    meses[hoy.getMonth()]
  }/${hoy.getFullYear()}`;

  /*══════════════  MOSTRAR-OCULTAR fieldsets según tipo  ═════════*/
  const selTipo = document.querySelector('select[name="tipo_Montacargas"]');
  const fsElect = document.querySelector("#montacargas-electrico");
  const fsGas = document.querySelector("#montacargas-gas");
  const cvsElect = document.querySelectorAll(".cv-electric");
  const cvsGas = document.querySelectorAll(".cv-gas");

  function toggleByTipo(tipo) {
    const elect = tipo === "Electrico";
    fsElect.style.display = elect ? "block" : "none";
    fsGas.style.display = elect ? "none" : "block";
    cvsElect.forEach((cv) => (cv.style.display = elect ? "block" : "none"));
    cvsGas.forEach((cv) => (cv.style.display = elect ? "none" : "block"));
  }
  if (selTipo) {
    selTipo.addEventListener("change", () => toggleByTipo(selTipo.value));
    toggleByTipo(selTipo.value || "");
  }

  /* =========== nuevo manejador =========== */
/* =========== nuevo manejador =========== */
const selFork  = document.getElementById("id_Montacargas");
const bloque   = document.getElementById("bloque‑inspeccion"); 

if (selFork && bloque){
  const aplicarTipoDesdeOption = () => {
      const opt  = selFork.options[selFork.selectedIndex];
      const tipo = opt ? opt.dataset.tipo : "";

      /* ①  muestra / oculta bloque completo */
      bloque.classList.toggle('hidden', !tipo);   // vacío ⇒ oculto

      /* ②  sigue usando tu lógica Electrico / Gas */
      toggleByTipo(tipo);

      const hiddenTipo = document.getElementById("tipo_Montacargas");
      if (hiddenTipo) hiddenTipo.value = tipo;
  };

  selFork.addEventListener("change", aplicarTipoDesdeOption);
  aplicarTipoDesdeOption();      // estado inicial
}



if (selFork) {                   // ← comprueba que exista
  const aplicarTipoDesdeOption = () => {
      const opt  = selFork.options[selFork.selectedIndex];
      const tipo = opt ? opt.dataset.tipo : "";
      toggleByTipo(tipo);

      /* si mantuviste el hidden */
      const hiddenTipo = document.getElementById("tipo_Montacargas");
      if (hiddenTipo) hiddenTipo.value = tipo;
  };

  selFork.addEventListener("change", aplicarTipoDesdeOption);
  aplicarTipoDesdeOption();      // estado inicial
}
  /* ======================================= */

  /*══════════════  SLIDERS – % y fracción  ══════════════════════*/
  function fraccion(v) {
    if (v <= 12) return "1/8";
    if (v <= 25) return "2/8";
    if (v <= 37) return "3/8";
    if (v < 50) return "1/2";
    if (v < 62) return "5/8";
    if (v < 75) return "3/4";
    if (v < 100) return "7/8";
    return "LLENO";
  }
  document.querySelectorAll('input[type="range"]').forEach((sl) => {
    const out = document.getElementById("valor" + sl.id);
    const upd = () => {
      out && (out.textContent = `${sl.value}% (${fraccion(+sl.value)})`);
    };
    sl.addEventListener("input", upd);
    upd();
  });

  /*════════  CHECKBOX  ↔  TEXTAREA  ═══════════*/
  document.querySelectorAll(".toggleCheckbox").forEach((ch) => {
    const ta = document.getElementById(ch.dataset.target);
    if (!ta) return; // seguridad

    // función que muestra u oculta
    const sync = () => {
      ta.style.display = ch.checked ? "none" : "block";
    };

    ch.addEventListener("change", sync); // al cambiar
    sync(); // ← estado inicial
  });

  /*══════════════  FIRMAS  ═════════════════════════════════════*/
  ["firma1", "firma2", "firma3"].forEach(initFirma);
  function initFirma(id) {
    const cv = document.getElementById(id);
    if (!cv) return;
    const ctx = cv.getContext("2d");
    function resize() {
      const r = window.devicePixelRatio || 1;
      cv.width = cv.clientWidth * r;
      cv.height = cv.clientHeight * r;
      ctx.scale(r, r);
    }
    resize();
    window.addEventListener("resize", resize);

    let draw = false;
    const pos = (e) => {
      const b = cv.getBoundingClientRect();
      const x = (e.touches ? e.touches[0].clientX : e.clientX) - b.left;
      const y = (e.touches ? e.touches[0].clientY : e.clientY) - b.top;
      return { x, y };
    };
    const start = (e) => {
      draw = true;
      ctx.beginPath();
      const p = pos(e);
      ctx.moveTo(p.x, p.y);
    };
    const move = (e) => {
      if (!draw) return;
      const p = pos(e);
      ctx.lineTo(p.x, p.y);
      ctx.stroke();
    };
    const end = () => (draw = false);
    ["mousedown", "touchstart"].forEach((ev) =>
      cv.addEventListener(ev, start, { passive: false })
    );
    ["mousemove", "touchmove"].forEach((ev) =>
      cv.addEventListener(ev, move, { passive: false })
    );
    ["mouseup", "mouseleave", "touchend"].forEach((ev) =>
      cv.addEventListener(ev, end)
    );
  }

  /*══════════════  CROQUIS DE DAÑOS  ═══════════════════════════*/
  const croquis = document.querySelectorAll("#falloFieldset canvas");
  const btnClr = document.getElementById("clearFallo");

  croquis.forEach((cv) => {
    /* imagen base */
    /* evita scroll nativo */
    cv.style.touchAction = "none"; //  ← equivalente a la regla CSS
    const img = new Image();
    img.src = cv.dataset.img;
    img.onload = () => {
      cv.getContext("2d").drawImage(img, 0, 0, cv.width, cv.height);
    };
    /* marca “sucio” */
    cv.dataset.dirty = "0";
    const ensuciar = () => (cv.dataset.dirty = "1");
    cv.addEventListener("mousedown", ensuciar);
    cv.addEventListener(
      "touchstart",
      (e) => {
        e.preventDefault();
        ensuciar();
      },
      { passive: false }
    );
    /* dibujo libre (rojo) */
    let d = false;
    const ctx = cv.getContext("2d");
    ctx.lineWidth = 2;
    ctx.lineCap = "round";
    ctx.strokeStyle = "#ff0000";
    const p = (e) => {
      const r = cv.getBoundingClientRect();
      return [
        (e.touches ? e.touches[0].clientX : e.clientX) - r.left,
        (e.touches ? e.touches[0].clientY : e.clientY) - r.top,
      ];
    };
    const st = (e) => {
      d = true;
      ctx.beginPath();
      ctx.moveTo(...p(e));
    };
    const mv = (e) => {
      if (!d) return;
      ctx.lineTo(...p(e));
      ctx.stroke();
    };
    const en = () => (d = false);
    ["mousedown", "touchstart"].forEach((ev) =>
      cv.addEventListener(
        ev,
        (e) => {
          e.preventDefault();
          st(e);
        },
        { passive: false }
      )
    );
    ["mousemove", "touchmove"].forEach((ev) =>
      cv.addEventListener(
        ev,
        (e) => {
          e.preventDefault();
          mv(e);
        },
        { passive: false }
      )
    );
    ["mouseup", "mouseleave", "touchend"].forEach((ev) =>
      cv.addEventListener(ev, en)
    );
  });

  /* limpiar croquis */
  if (btnClr) {
    btnClr.addEventListener("click", () => {
      croquis.forEach((cv) => {
        clearCanvas(cv.id);
        const img = new Image();
        img.src = cv.dataset.img;
        img.onload = () => {
          cv.getContext("2d").drawImage(img, 0, 0, cv.width, cv.height);
        };
        cv.dataset.dirty = "0";
      });
    });
  }

  /*══════════════  ENVÍO DEL FORMULARIO  ═══════════════════════*/
  const form = document.querySelector("form.inspection-form");

  form.addEventListener("submit", () => {
    /* 1 · sólo enviamos las casillas des-marcadas (fallos) */
    document.querySelectorAll(".toggleCheckbox").forEach((ch) => {
      if (!ch.checked) {
        const h = document.createElement("input");
        h.type = "hidden";
        h.name = ch.name;
        h.value = "1"; // guardaremos 1
        form.appendChild(h);
      }
      ch.disabled = true; // evita que el checkbox viaje
    });

    /* 2 · solo serializamos canvas visibles **y** modificados */
    croquis.forEach((cv) => {
      if (cv.style.display === "none") return; // oculto
      if (cv.dataset.dirty !== "1") return; // sin cambios

      const h = document.createElement("input");
      h.type = "hidden";
      h.name = cv.id; // img_electrico_3 …
      h.value = cv.toDataURL("image/png");
      form.appendChild(h);
    });
  });
});
