// 1. LÓGICA DE MODO OSCURO
const btnTheme = document.querySelector('#theme-toggle');
const body = document.body;

// Revisar si hay un tema guardado en el navegador [cite: 2]
const temaGuardado = localStorage.getItem('theme');

if (temaGuardado === 'dark') {
    body.classList.add('dark-mode');
}

// Evento para cambiar el tema al hacer clic [cite: 2]
if (btnTheme) {
    btnTheme.addEventListener('click', () => {
        body.classList.toggle('dark-mode');

        if (body.classList.contains('dark-mode')) {
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
    });
}

// 2. LÓGICA DEL BOTÓN "VOLVER ARRIBA" [cite: 2]
const btnSubir = document.querySelector("#btnSubir");

window.onscroll = function() {
    // El botón aparece si el usuario baja más de 100px [cite: 2]
    if (document.body.scrollTop > 100 || document.documentElement.scrollTop > 100) {
        btnSubir.style.display = "block";
    } else {
        btnSubir.style.display = "none";
    }
};

if (btnSubir) {
    btnSubir.addEventListener("click", () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth' // Sube con un efecto suave [cite: 2]
        });
    });
}

// 3. SALUDO DINÁMICO (SEGÚN LA HORA)
const etiquetaSaludo = document.querySelector('#saludo');
if (etiquetaSaludo) {
    const hora = new Date().getHours();
    let mensaje;

    if (hora >= 6 && hora < 12) {
        mensaje = "¡Buenos días! Estudiante de Desarrollo de Software";
    } else if (hora >= 12 && hora < 19) {
        mensaje = "¡Buenas tardes! Estudiante de Desarrollo de Software";
    } else {
        mensaje = "¡Buenas noches! Estudiante de Desarrollo de Software";
    }
    
    etiquetaSaludo.textContent = mensaje;
}
// --- EFECTO MÁQUINA DE ESCRIBIR ---
const titulo = document.getElementById('maquina-escribir');
if (titulo) {
    const texto = titulo.innerText;
    titulo.innerText = ''; // Limpiamos el texto original
    let i = 0;

    function escribir() {
        if (i < texto.length) {
            titulo.innerHTML += texto.charAt(i);
            i++;
            setTimeout(escribir, 150); // Velocidad de escritura (150ms)
        }
    }
    escribir();
}