(() => {
  const $ = (selector, root = document) => root.querySelector(selector);
  const body = document.body;
  const savedTheme = localStorage.getItem("theme");
  const theme =
    savedTheme ||
    (matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light");
  body.classList.toggle("dark", theme === "dark");

  let muted = localStorage.getItem("muted") === "true";
  let audioContext;
  const muteButton = $("#mute-toggle");
  const updateMuteLabel = () => {
    if (muteButton) muteButton.textContent = muted ? "Sound off" : "Sound on";
  };
  updateMuteLabel();
  muteButton?.addEventListener("click", () => {
    muted = !muted;
    localStorage.setItem("muted", String(muted));
    updateMuteLabel();
  });

  function audio() {
    if (muted) return null;
    try {
      audioContext ||= new (window.AudioContext || window.webkitAudioContext)();
      if (audioContext.state === "suspended") audioContext.resume();
      return audioContext;
    } catch {
      return null;
    }
  }
  function tone(frequency = 620, duration = 0.14) {
    const context = audio();
    if (!context) return;
    const oscillator = context.createOscillator();
    const gain = context.createGain();
    oscillator.type = "sine";
    oscillator.frequency.setValueAtTime(frequency, context.currentTime);
    oscillator.frequency.exponentialRampToValueAtTime(
      Math.max(80, frequency * 0.72),
      context.currentTime + duration,
    );
    gain.gain.setValueAtTime(0.045, context.currentTime);
    gain.gain.exponentialRampToValueAtTime(
      0.001,
      context.currentTime + duration,
    );
    oscillator.connect(gain).connect(context.destination);
    oscillator.start();
    oscillator.stop(context.currentTime + duration + 0.01);
  }
  const pull = $("#theme-toggle");
  const cordPath = $("#cord-path");
  const bead = $(".cord-bead");
  let pullStart = null;
  let pullOriginX = 0;
  let pulled = false;
  let cordTargetX = 0;
  let cordTargetY = 0;
  let cordX = 0,
    cordY = 0,
    cordVX = 0,
    cordVY = 0,
    cordPhase = 0;
  let cordFrame = 0;
  function switchTheme() {
    body.classList.toggle("dark");
    localStorage.setItem(
      "theme",
      body.classList.contains("dark") ? "dark" : "light",
    );
    tone(410);
  }
  function animateCord() {
    const ax = (cordTargetX - cordX) * 0.105 - cordVX * 0.055;
    const ay = (cordTargetY - cordY) * 0.105 - cordVY * 0.055;
    cordVX += ax;
    cordVY += ay;
    cordX += cordVX;
    cordY += cordVY;
    cordPhase += 0.21;
    const x = Math.max(-105, Math.min(105, cordX));
    const baseY = innerWidth <= 760 ? 134 : 206;
    const endY = Math.max(baseY - 25, Math.min(baseY + 145, baseY + cordY));
    const wiggle =
      (Math.abs(cordVX) + Math.abs(cordVY)) * 1.9 +
      Math.abs(cordY) * 0.18 +
      (pullStart === null ? 0 : 28 + Math.abs(cordY) * 0.38);
    const loops = Math.min(9, Math.max(2, wiggle / 10));
    let path = `M20 0 C ${20 + x * 0.25} 28 ${20 - x * 0.18} 54 ${20 + x * 0.35} 76`;
    const startY = 76,
      length = endY - startY,
      turns = Math.max(1, loops);
    for (let i = 1; i <= 30; i++) {
      const t = i / 30,
        amp = Math.sin(Math.PI * t) * Math.min(42, wiggle * 0.8);
      const px =
        20 +
        x * 0.35 * (1 - t) +
        Math.sin(t * Math.PI * 2 * turns + cordPhase) * amp;
      const py = startY + length * t;
      path += ` L ${px.toFixed(1)} ${py.toFixed(1)}`;
    }
    if (cordPath) cordPath.setAttribute("d", path);
    if (bead) bead.style.top = `${endY}px`;
    if (
      Math.abs(cordTargetX - cordX) > 0.25 ||
      Math.abs(cordTargetY - cordY) > 0.25 ||
      Math.abs(cordVX) > 0.25 ||
      Math.abs(cordVY) > 0.25 ||
      wiggle > 1
    )
      cordFrame = requestAnimationFrame(animateCord);
    else cordFrame = 0;
  }
  function wakeCord() {
    if (!cordFrame) cordFrame = requestAnimationFrame(animateCord);
  }
  pull?.addEventListener("pointerdown", (event) => {
    pullStart = event.clientY;
    pullOriginX = event.clientX;
    pulled = false;
    pull.setPointerCapture(event.pointerId);
    cordTargetX = 0;
    cordTargetY = 0;
  });
  pull?.addEventListener("pointermove", (event) => {
    if (pullStart === null) return;
    const deltaY = Math.max(0, event.clientY - pullStart);
    const deltaX = event.clientX - pullOriginX;
    cordTargetX = Math.max(-90, Math.min(90, deltaX * 0.8));
    cordTargetY = Math.min(145, deltaY * 0.95);
    wakeCord();
  });
  pull?.addEventListener("pointerup", (event) => {
    if (pullStart === null) return;
    const distance = event.clientY - pullStart;
    if (distance > 18) {
      switchTheme();
      pulled = true;
    }
    pullStart = null;
    cordTargetX = Math.max(
      -90,
      Math.min(90, (event.clientX - pullOriginX) * 1.5),
    );
    cordTargetY = Math.min(145, distance * 0.9);
    cordVX += Math.sign(cordTargetX || 1) * 9;
    cordVY += Math.max(8, Math.abs(distance) * 0.14);
    setTimeout(() => {
      cordTargetX = 0;
      cordTargetY = 0;
      wakeCord();
    }, 40);
    wakeCord();
  });
  pull?.addEventListener("pointercancel", () => {
    pullStart = null;
    cordTargetX = 0;
    cordTargetY = 0;
    cordVX *= -0.8;
    cordVY *= -0.8;
    wakeCord();
  });
  pull?.addEventListener("click", (event) => {
    if (event.detail === 0) switchTheme();
    else if (!pulled) switchTheme();
    pulled = false;
  });

  function updateClock() {
    const now = new Date();
    const time = now.toLocaleTimeString([], {
      hour: "numeric",
      minute: "2-digit",
    });
    const date = now.toLocaleDateString([], {
      day: "numeric",
      month: "long",
      year: "numeric",
    });
    const display = $("#local-time");
    if (display)
      display.textContent =
        innerWidth <= 600
          ? `Local time ${time}`
          : `Local time ${time} · ${date}`;
  }
  updateClock();
  setInterval(updateClock, 30000);
  const navButton = $(".nav-toggle");
  const nav = $("#main-nav");
  navButton?.addEventListener("click", () => {
    const open = nav.classList.toggle("open");
    navButton.setAttribute("aria-expanded", String(open));
  });

  // A layered paper sheet flips once for each deliberate click, swipe, key, or wheel gesture.
  const roles = [
    "Web Developer",
    "App Developer",
    "Graphic Designer",
    "UI/UX Designer",
    "Painter",
    "Data Analyst",
  ];
  const notepad = $("#notepad");
  let frontSheet = $(".pad-current");
  let underSheet = $(".pad-under");
  let roleIndex = 0;
  let flipping = false;
  let wheelAt = 0;
  let pointerStart = null;
  let suppressNextClick = false;
  let hoverLastY = null;
  let hoverFlipUsed = false;
  let padPaused = false;
  let padAutoTimer = 0;
  function schedulePadAdvance() {
    clearTimeout(padAutoTimer);
    if (!notepad) return;
    padAutoTimer = setTimeout(() => {
      if (!padPaused && !flipping) flipPage(1);
      else schedulePadAdvance();
    }, 2200);
  }
  function fillSheet(sheet, index) {
    const title = $(".sheet-front b", sheet);
    const count = $(".sheet-front small", sheet);
    if (title) title.textContent = roles[index];
    if (count) count.textContent = `0${index + 1} / 06`;
  }
  function flipPage(direction = 1) {
    if (!frontSheet || !underSheet || flipping) return;
    flipping = true;
    const nextIndex = (roleIndex + direction + roles.length) % roles.length;
    fillSheet(underSheet, nextIndex);
    frontSheet.classList.remove("turning");
    void frontSheet.offsetWidth;
    frontSheet.classList.toggle("turn-down", direction < 0);
    frontSheet.classList.add("turning");
    notepad.classList.add("coil-wobble");
    setTimeout(() => {
      frontSheet.classList.remove("current", "pad-current", "turning");
      frontSheet.classList.remove("turn-down");
      frontSheet.classList.add("under", "pad-under");
      underSheet.classList.remove("under", "pad-under");
      underSheet.classList.add("current", "pad-current");
      const oldFront = frontSheet;
      frontSheet = underSheet;
      underSheet = oldFront;
      roleIndex = nextIndex;
      fillSheet(underSheet, (roleIndex + 1) % roles.length);
      flipping = false;
      notepad.classList.remove("coil-wobble");
      schedulePadAdvance();
    }, 780);
  }
  notepad?.addEventListener("click", () => {
    if (suppressNextClick) {
      suppressNextClick = false;
      return;
    }
    flipPage(1);
  });
  notepad?.addEventListener("pointerenter", (event) => {
    if (event.pointerType === "mouse") {
      hoverLastY = event.clientY;
      hoverFlipUsed = false;
    }
  });
  notepad?.addEventListener("pointermove", (event) => {
    if (event.pointerType !== "mouse" || hoverLastY === null || hoverFlipUsed)
      return;
    const delta = event.clientY - hoverLastY;
    if (Math.abs(delta) >= 34) {
      hoverFlipUsed = true;
      suppressNextClick = true;
      flipPage(delta < 0 ? 1 : -1);
      setTimeout(() => {
        suppressNextClick = false;
      }, 850);
    }
    hoverLastY = event.clientY;
  });
  notepad?.addEventListener("pointerleave", () => {
    hoverLastY = null;
    hoverFlipUsed = false;
  });
  notepad?.addEventListener(
    "wheel",
    (event) => {
      event.preventDefault();
      const now = Date.now();
      if (Math.abs(event.deltaY) < 10 || now - wheelAt < 720) return;
      wheelAt = now;
      flipPage(event.deltaY < 0 ? 1 : -1);
    },
    { passive: false },
  );
  notepad?.addEventListener("pointerdown", (event) => {
    padPaused = true;
    pointerStart = event.clientY;
    if (event.pointerType !== "mouse")
      notepad.setPointerCapture(event.pointerId);
  });
  notepad?.addEventListener("pointerup", (event) => {
    if (pointerStart === null) return;
    const distance = pointerStart - event.clientY;
    pointerStart = null;
    padPaused = false;
    if (
      Math.abs(distance) > 35 &&
      !(event.pointerType === "mouse" && hoverFlipUsed)
    ) {
      suppressNextClick = true;
      flipPage(distance > 0 ? 1 : -1);
      setTimeout(() => {
        suppressNextClick = false;
      }, 850);
    }
  });
  notepad?.addEventListener("keydown", (event) => {
    if (["ArrowUp", "ArrowRight"].includes(event.key)) {
      event.preventDefault();
      flipPage(1);
    }
    if (["ArrowDown", "ArrowLeft"].includes(event.key)) {
      event.preventDefault();
      flipPage(-1);
    }
    if (event.key === "Enter" || event.key === " ") {
      event.preventDefault();
      flipPage(1);
    }
  });
  notepad?.addEventListener("pointercancel", () => {
    pointerStart = null;
    padPaused = false;
  });
  schedulePadAdvance();

  // Grayscale is painted along the pointer path over the permanent colour portrait.
  const portrait = $("#portrait-wrap");
  const brush = $(".portrait-brush");
  let brushMarks = [];
  let lastBrushPoint = null;
  let brushClearTimer;
  let painting = false;
  function paintAt(clientX, clientY) {
    if (!portrait || !brush) return;
    const rect = portrait.getBoundingClientRect();
    const x = Math.max(0, Math.min(rect.width, clientX - rect.left));
    const y = Math.max(0, Math.min(rect.height, clientY - rect.top));
    if (lastBrushPoint) {
      const dx = x - lastBrushPoint.x,
        dy = y - lastBrushPoint.y;
      const steps = Math.max(1, Math.ceil(Math.hypot(dx, dy) / 9));
      for (let i = 1; i <= steps; i++)
        brushMarks.push({
          x: lastBrushPoint.x + (dx * i) / steps,
          y: lastBrushPoint.y + (dy * i) / steps,
        });
    } else brushMarks.push({ x, y });
    lastBrushPoint = { x, y };
    brushMarks = brushMarks.slice(-120);
    const layers = brushMarks
      .map(
        (point) =>
          `radial-gradient(circle 38px at ${point.x}px ${point.y}px, #000 0 68%, transparent 100%)`,
      )
      .join(",");
    brush.style.webkitMaskImage = layers;
    brush.style.maskImage = layers;
    portrait.classList.add("brush-active");
    clearTimeout(brushClearTimer);
  }
  portrait?.addEventListener("pointerdown", (event) => {
    painting = true;
    lastBrushPoint = null;
    portrait.setPointerCapture?.(event.pointerId);
    paintAt(event.clientX, event.clientY);
  });
  portrait?.addEventListener("pointermove", (event) => {
    if (
      event.pointerType === "mouse" &&
      event.buttons === 0 &&
      !portrait.matches(":hover") &&
      !painting
    )
      return;
    paintAt(event.clientX, event.clientY);
  });
  const endPainting = () => {
    painting = false;
    lastBrushPoint = null;
  };
  portrait?.addEventListener("pointerup", endPainting);
  portrait?.addEventListener("pointercancel", endPainting);
  portrait?.addEventListener("lostpointercapture", endPainting);
  portrait?.addEventListener("pointerleave", () => {
    lastBrushPoint = null;
    brushClearTimer = setTimeout(() => {
      brushMarks = [];
      if (brush) {
        brush.style.maskImage = "";
        brush.style.webkitMaskImage = "";
      }
      portrait?.classList.remove("brush-active");
    }, 1300);
  });

  const abilityButton = $("#ability");
  const abilityCard = $("#ability-card");
  const abilityClose = $("#ability-close");
  function setAbility(open) {
    if (!abilityButton || !abilityCard) return;
    abilityCard.hidden = !open;
    abilityButton.setAttribute("aria-expanded", String(open));
  }
  abilityButton?.addEventListener("click", (event) => {
    event.stopPropagation();
    setAbility(abilityCard.hidden);
  });
  abilityCard?.addEventListener("click", (event) => event.stopPropagation());
  abilityClose?.addEventListener("click", () => setAbility(false));
  document.addEventListener("click", (event) => {
    if (!event.target.closest("#ability-card,#ability")) setAbility(false);
  });
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") setAbility(false);
  });

  document.querySelectorAll(".door").forEach((door) =>
    door.addEventListener("click", (event) => {
      if (matchMedia("(prefers-reduced-motion: reduce)").matches) return;
      event.preventDefault();
      tone(190, 0.22);
      const rect = door.getBoundingClientRect();
      const overlay = document.createElement("div");
      overlay.className = "door-transition";
      const room = document.createElement("iframe");
      room.className = "door-room-frame";
      room.title = `${$(".door b", door)?.textContent || "Project"} room`;
      room.setAttribute("aria-hidden", "true");
      room.tabIndex = -1;
      room.setAttribute("scrolling", "no");
      room.src = door.href;
      overlay.append(room);
      const clone = door.cloneNode(true);
      clone.classList.add("door-clone");
      clone.removeAttribute("href");
      clone.setAttribute("aria-hidden", "true");
      clone.style.left = `${rect.left}px`;
      clone.style.top = `${rect.top}px`;
      clone.style.width = `${rect.width}px`;
      clone.style.height = `${rect.height}px`;
      overlay.append(clone);
      document.body.append(overlay);
      let transitionStarted = false;
      function revealRoom() {
        if (transitionStarted) return;
        transitionStarted = true;
        requestAnimationFrame(() =>
          requestAnimationFrame(() => overlay.classList.add("active")),
        );
        setTimeout(() => {
          window.location.href = door.href;
        }, 760);
      }
      room.addEventListener(
        "load",
        () => {
          try {
            const roomDoc = room.contentDocument;
            if (roomDoc) {
              roomDoc.documentElement.style.backgroundColor = "#141412";
              roomDoc.documentElement.style.overflow = "hidden";
              if (roomDoc.body) {
                roomDoc.body.style.backgroundColor = "#141412";
                roomDoc.body.style.overflow = "hidden";
              }
            }
          } catch (_) {
            /* The parent transition remains safely opaque if frame styling is unavailable. */
          }
          revealRoom();
        },
        { once: true },
      );
      setTimeout(revealRoom, 450);
    }),
  );

  const search = $("#project-search");
  const filter = $("#door-filter");
  const cards = [...document.querySelectorAll(".project-card[data-door]")];
  function applyProjectFilters() {
    let visible = 0;
    cards.forEach((card) => {
      const match =
        (!filter?.value || card.dataset.door === filter.value) &&
        (!search?.value ||
          card.dataset.search.includes(search.value.toLowerCase()));
      card.hidden = !match;
      if (match) visible++;
    });
    const empty = $("#empty-projects");
    if (empty) empty.hidden = visible > 0;
  }
  search?.addEventListener("input", applyProjectFilters);
  filter?.addEventListener("change", applyProjectFilters);
  applyProjectFilters();

  const contactForm = $("#contact-form");
  contactForm?.addEventListener("submit", (event) => {
    let invalid = false;
    contactForm.querySelectorAll("[required]").forEach((field) => {
      if (!field.checkValidity()) {
        invalid = true;
        field.reportValidity();
      }
    });
    if (invalid) {
      event.preventDefault();
      const feedback = $(".form-feedback", contactForm);
      if (feedback)
        feedback.textContent =
          "Please complete each field with valid information.";
    }
  });

  const timelineLabels = document.querySelectorAll(".timeline-item .eyebrow");
  const duration = $("#experience-duration");
  if (timelineLabels.length && duration) {
    let earliest = null;
    timelineLabels.forEach((label) => {
      const match = label.textContent.match(/([A-Z]{3}) (\d{4})/);
      if (match) {
        const date = new Date(`${match[1]} 1, ${match[2]}`);
        if (!earliest || date < earliest) earliest = date;
      }
    });
    if (earliest) {
      const months = Math.max(
        0,
        (new Date().getFullYear() - earliest.getFullYear()) * 12 +
          new Date().getMonth() -
          earliest.getMonth(),
      );
      duration.textContent = `${Math.floor(months / 12)} years ${months % 12} months of experience`;
    }
  }
})();
