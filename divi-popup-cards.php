<?php
/**
 * Plugin Name: DCI Popup Cards
 * Plugin URI:
 * Description: Complemento para añadir popups de pantalla completa a las tarjetas horizontales
 * Version: 1.0.20
 * Author: Axel Tinoco | Gerundio 💙
 * Author URI:
 * License: GPL2
 */

// Si este archivo se llama directamente, abortar.
if (!defined("WPINC")) {
    die();
}

/**
 * Enqueue scripts and styles
 */
function dci_popup_enqueue_scripts()
{
    // Registrar script del popup
    wp_register_script("dci-popup-script", false);
    wp_enqueue_script("dci-popup-script");

    // Registrar estilos
    wp_register_style("dci-popup-style", false);
    wp_enqueue_style("dci-popup-style");

    // Estilos inline del popup
    wp_add_inline_style(
        "dci-popup-style",
        '
    /* Cursor para indicar que las tarjetas son clickeables */
        .horizontal-card {
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .horizontal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Estilos para el popup */
        .dci-popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .dci-popup-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .dci-popup-content {
            background-color: #232323;
            width: 90%;
            min-height: 600px;
            border-radius: 0;
            padding: 40px;
            position: relative;
            overflow: auto;
            max-height: 90vh;
            transform: scale(0.5);
            opacity: 0;
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.3s ease;
        }

        .dci-popup-overlay.active .dci-popup-content {
            transform: scale(1);
            opacity: 1;
        }

        .dci-popup-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            z-index: 10;
            transition: transform 0.3s ease;
            color: #fff;
        }

        .dci-popup-close:hover {
            transform: rotate(90deg);
        }

        .dci-popup-close:before, .dci-popup-close:after {
            content: "";
            position: absolute;
            width: 20px;
            height: 2px;
            background-color: #fff;
        }

        .dci-popup-close:before {
            transform: rotate(45deg);
        }

        .dci-popup-close:after {
            transform: rotate(-45deg);
        }

        .dci-popup-title {
            font-size: 36px;
            margin-bottom: 30px;
            color: #01FFB4;
            font-weight: 300;
        }

        /* Estructura de tres columnas */
        .dci-card-interior {
            display: grid;
            grid-template-columns: minmax(450px, 25%) minmax(250px, 40%) minmax(250px, 35%);
            gap: 30px;
            width: 100%;
        }

        /* Primera columna - Meta información */

        .dci-card-left-column {
            display: flex;
            flex-direction: column;
        }
        .dci-card-flex-container {
          display: flex;
          flex-direction: row;
          gap:1rem;
        }

        .dci-card-illustration {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .dci-card-meta-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .dci-card-meta-section {
            color: #fff;
        }

        .dci-card-meta-section h4 {
            color: #01FFB4;
            font-size: 14px;
            padding-bottom: 5px;
            font-weight: 700;
        }

        .dci-card-meta-section ul {
            list-style-type: disc;
            padding-left: 20px;
            margin-bottom: 15px;
        }


        /* Segunda columna - Contenido principal */
        .dci-card-middle-column {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        /* Tercera columna - Vida financiera y métricas */
        .dci-card-right-column {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .dci-card-content-section {
            margin-bottom: 0px;
        }

        .dci-card-content-section h3 {
            color: #01FFB4;
            font-size: 14px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .dci-card-content-section ul {
            list-style-type: disc;
            padding-left: 20px;
            margin-bottom: 15px;
        }

        .dci-card-content-section li {
            position: relative;
        }


        /* Estilos para las métricas */
        .dci-card-metricas {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 30px;
        }

        .dci-metrica-item {
            margin-bottom: 15px;
        }

        .dci-metrica-title {
            color: #01FFB4;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .dci-metrica-bar {
            height: 6px;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
            position: relative;
            margin-bottom: 5px;
        }

        .dci-metrica-fill {
            position: absolute;
            height: 100%;
            background-color: #01FFB4;
            border-radius: 3px;
        }

        .dci-metrica-labels {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Animación de entrada tipo bounce */
        @keyframes popupBounceIn {
            0% { transform: scale(0.3); opacity: 0; }
            20% { transform: scale(1.1); }
            40% { transform: scale(0.9); }
            60% { transform: scale(1.03); }
            80% { transform: scale(0.97); }
            100% { transform: scale(1); opacity: 1; }
        }

        .dci-bounce-animation {
            animation: popupBounceIn 0.6s ease-in-out forwards;
        }

        .dci-metrica-tooltip {
            background-color: #6050FF;
            color: white;
            padding: 10px 15px;
            border-radius: 4px;
            position: absolute;
            top: -25px;
            left: calc(var(--target-position) - 10%);
            transform: translateX(-50%);
            font-size: 14px;
            max-width: 250px;
            text-align: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            z-index: 100;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            pointer-events: none;
        }

        /* Flecha del tooltip */
        .dci-metrica-tooltip:after {
            content: "";
            position: absolute;
            top: 100%;
            left: calc(50% - 10%);
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-top: 8px solid #6050FF;
        }

        /* Estado activo del tooltip */
        .dci-metrica-tooltip.active {
            opacity: 1;
            visibility: visible;
        }

        /* Punto interactivo en la barra de métrica */
        .dci-metrica-point {
            position: absolute;
            width: 20px;
            height: 20px;
            background-color: #6050FF;
            border-radius: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            z-index: 5;
            border: 2px solid white;
        }

        .dci-metrica-point:hover {
            transform: translate(-50%, -50%) scale(1.2); /* Aumentamos ligeramente la escala para mejor feedback */
            box-shadow: 0 0 15px rgba(96, 80, 255, 0.8);
        }

        /* Animación para tooltip */
        @keyframes tooltipSlideIn {
            0% { opacity: 0; transform: translateX(-50%) translateY(10px); }
            100% { opacity: 1; transform: translateX(-50%) translateY(0); }
        }

        .dci-metrica-tooltip.animated {
            animation: tooltipSlideIn 0.4s ease forwards;
        }

        /* Animación para el punto de métrica */
        @keyframes pointSlide {
            0% { left: 0%; }
            100% { left: var(--target-position); }
        }

        .dci-metrica-point.animated {
            animation: pointSlide 1s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

            ',
    );

    // Script inline del popup
    wp_add_inline_script(
        "dci-popup-script",
        '
    document.addEventListener("DOMContentLoaded", function() {
        // Crear el contenedor de popups si no existe
        let popupContainer = document.getElementById("dci-popups-container");
        if (!popupContainer) {
            popupContainer = document.createElement("div");
            popupContainer.id = "dci-popups-container";
            document.body.appendChild(popupContainer);
        }

        // Función para extraer contenido entre tags
        function extractContent(text, startTag, endTag) {
            const startPos = text.indexOf(startTag);
            if (startPos === -1) return "";

            const endPos = text.indexOf(endTag, startPos + startTag.length);
            if (endPos === -1) return "";

            return text.substring(startPos + startTag.length, endPos).trim();
        }

        // PASO 1: LIMPIAR CONTENIDO VISIBLE DE LAS TARJETAS
        const cards = document.querySelectorAll(".horizontal-card");
        cards.forEach((card, index) => {
            // Obtener los divs con contenido
            const cardContent = card.querySelector(".card-content-scroll > div");
            if (!cardContent) return;

            // Almacenar el contenido original completo como atributo data para uso posterior
            const originalContent = cardContent.innerHTML;
            card.setAttribute("data-full-content", originalContent);

            // Extraer solo el texto de presentación (antes del primer tag de corchetes)
            const mainContent = originalContent.split("[card_")[0].trim();

            // Reemplazar el contenido visible solo con el texto principal
            cardContent.innerHTML = mainContent;

            // Añadir evento clic
            card.addEventListener("click", function() {
                openCardPopup(card, index);
            });
        });

        // Función para configurar los tooltips en las métricas
        function setupMetricasTooltips(popupContent, customTooltips = {}) {
          popupContent.querySelectorAll(".dci-metrica-item").forEach(metrica => {
              const metricaBar = metrica.querySelector(".dci-metrica-bar");
              const metricaFill = metrica.querySelector(".dci-metrica-fill");

              if (!metricaBar || !metricaFill) return;

              // Identificar qué tipo de métrica es
              const metricaTitle = metrica.querySelector(".dci-metrica-title").textContent.toLowerCase();
              let metricaType = "";

              if (metricaTitle.includes("gestión")) metricaType = "gestion";
              else if (metricaTitle.includes("visión")) metricaType = "vision";
              else if (metricaTitle.includes("prioridades")) metricaType = "prioridades";
              else if (metricaTitle.includes("actitud")) metricaType = "actitud";
              else if (metricaTitle.includes("riesgo")) metricaType = "riesgo";

              if (!metricaType) return;

              // Obtener el valor actual de la métrica (en porcentaje)
              const widthStr = metricaFill.style.width || "50%";
              const metricaValue = parseInt(widthStr);

              // Usar el texto personalizado si existe
              const tooltipText = customTooltips[metricaType] || "Valor: " + metricaValue + "%";

              // Crear el tooltip
              const tooltip = document.createElement("div");
              tooltip.className = "dci-metrica-tooltip";
              tooltip.style.setProperty("--target-position", `${metricaValue}%`);
              tooltip.textContent = tooltipText;

                // Crear el punto interactivo
                const point = document.createElement("div");
                point.className = "dci-metrica-point";
                point.style.setProperty("--target-position", `${metricaValue}%`);
                point.style.left = "0%"; // Comienza en 0 para la animación

                // Añadir el punto y tooltip a la barra
                metricaBar.appendChild(point);
                metricaBar.appendChild(tooltip);

                // Manejar eventos para mostrar/ocultar tooltip
                point.addEventListener("mouseenter", () => {
                    tooltip.classList.add("active", "animated");
                });

                point.addEventListener("mouseleave", () => {
                    tooltip.classList.remove("active", "animated");
                });

                // Iniciar la animación del punto después de un breve retraso
                setTimeout(() => {
                    point.classList.add("animated");
                }, 300 + Math.random() * 200); // Añade un poco de variabilidad en el timing
            });
        }

        // Función para abrir el popup
        function openCardPopup(card, index) {
            // Extraer información de la tarjeta
            const bgColor = card.style.backgroundColor;
            const title = card.querySelector("h3").textContent;
            const titleColor = card.querySelector("h3").style.color;
            const contentColor = card.querySelector(".card-content-scroll > div").style.color;
            const lottieEl = card.querySelector("lottie-player");

            // Obtener el contenido completo
            const fullContent = card.getAttribute("data-full-content") || "";

            // Extraer cada sección del contenido
            const driverContent = extractContent(fullContent, "[card_driver]", "[/card_driver]");
            const oportunidadesContent = extractContent(fullContent, "[card_oportunidades]", "[/card_oportunidades]");
            const descripcionContent = extractContent(fullContent, "[card_descripcion]", "[/card_descripcion]");
            const necesidadContent = extractContent(fullContent, "[card_necesidad]", "[/card_necesidad]");
            const experienciaContent = extractContent(fullContent, "[card_experiencia]", "[/card_experiencia]");
            const conocimientoContent = extractContent(fullContent, "[card_conocimiento]", "[/card_conocimiento]");
            const comportamientoContent = extractContent(fullContent, "[card_comportamiento]", "[/card_comportamiento]");
            const vidaFinancieraContent = extractContent(fullContent, "[card_vida_financiera]", "[/card_vida_financiera]");

            // Extraer textos para tooltips
            const tooltipGestion = extractContent(fullContent, "[card_tooltip_gestion]", "[/card_tooltip_gestion]");
            const tooltipVision = extractContent(fullContent, "[card_tooltip_vision]", "[/card_tooltip_vision]");
            const tooltipPrioridades = extractContent(fullContent, "[card_tooltip_prioridades]", "[/card_tooltip_prioridades]");
            const tooltipActitud = extractContent(fullContent, "[card_tooltip_actitud]", "[/card_tooltip_actitud]");
            const tooltipRiesgo = extractContent(fullContent, "[card_tooltip_riesgo]", "[/card_tooltip_riesgo]");

            // Crear un objeto con los textos de los tooltips
            const cardTooltips = {
                gestion: tooltipGestion || "Texto por defecto para gestión",
                vision: tooltipVision || "Texto por defecto para visión",
                prioridades: tooltipPrioridades || "Texto por defecto para prioridades",
                actitud: tooltipActitud || "Texto por defecto para actitud",
                riesgo: tooltipRiesgo || "Texto por defecto para riesgo"
            };

            // Extraer métricas
            let metricas = {
                gestion: 50,
                vision: 30,
                prioridades: 70,
                actitud: 60,
                riesgo: 20
            };

            const metricasMatch = fullContent.match(/\\[card_metricas([^\\]]+)\\]/);
            if (metricasMatch && metricasMatch[1]) {
                const metricasStr = metricasMatch[1];

                // Extraer los valores de las métricas
                const getMetricaValue = (name) => {
                    const match = metricasStr.match(new RegExp(name + "=\"([0-9]+)\""));
                    return match && match[1] ? parseInt(match[1], 10) : null;
                };

                // Actualizar solo si los valores existen
                const gestion = getMetricaValue("gestion");
                if (gestion !== null) metricas.gestion = gestion;

                const vision = getMetricaValue("vision");
                if (vision !== null) metricas.vision = vision;

                const prioridades = getMetricaValue("prioridades");
                if (prioridades !== null) metricas.prioridades = prioridades;

                const actitud = getMetricaValue("actitud");
                if (actitud !== null) metricas.actitud = actitud;

                const riesgo = getMetricaValue("riesgo");
                if (riesgo !== null) metricas.riesgo = riesgo;
            }

            // ID único para este popup
            const popupId = "dci-popup-" + index;

            // Verificar si ya existe este popup
            let popup = document.getElementById(popupId);
            if (!popup) {
                // Crear el popup
                popup = document.createElement("div");
                popup.id = popupId;
                popup.className = "dci-popup-overlay";
                // Contenido inicial del popup con estructura de tres columnas
                popup.innerHTML = `
                    <div class="dci-popup-content" style="background-color: #232323">
                        <div class="dci-popup-close"></div>
                        <h2 class="dci-popup-title" style="color: ${titleColor}">${title}</h2>
                        <div class="dci-card-interior">
                            <!-- Primera columna: Meta información -->
                            <div class="dci-card-left-column">
                                <div class="dci-card-illustration" style="background: ${bgColor}" ></div>
                                <div class="dci-card-meta-info">
                                    <div class="dci-card-flex-container">
                                      <div class="dci-card-meta-section">
                                          <h4>Driver principal</h4>
                                          <div class="dci-driver-content">${driverContent}</div>
                                      </div>

                                      <div class="dci-card-meta-section">
                                          <h4>Oportunidades en el journey</h4>
                                          <div class="dci-oportunidades-content">${oportunidadesContent}</div>
                                      </div>
                                    </div>


                                    <div class="dci-card-meta-section">
                                        <h4>Descripción</h4>
                                        <div class="dci-descripcion-content">${descripcionContent}</div>
                                    </div>

                                    <div class="dci-card-meta-section">
                                        <h4>Necesidad para llegar a la digitalización financiera</h4>
                                        <div class="dci-necesidad-content">${necesidadContent}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Segunda columna: Experiencia, Conocimiento y Comportamiento -->
                            <div class="dci-card-middle-column">
                                <div class="dci-card-content-section">
                                    <h3 style="color: #01FFB4">Experiencia</h3>
                                    <div class="dci-experiencia-content" style="color:#fff">${experienciaContent}</div>
                                </div>

                                <div class="dci-card-content-section">
                                    <h3 style="color: #01FFB4">Conocimiento</h3>
                                    <div class="dci-conocimiento-content" style="color:#fff">${conocimientoContent}</div>
                                </div>

                                <div class="dci-card-content-section">
                                    <h3 style="color: #01FFB4">Comportamiento</h3>
                                    <div class="dci-comportamiento-content" style="color:#fff">${comportamientoContent}</div>
                                </div>
                            </div>

                            <!-- Tercera columna: Vida financiera y métricas -->
                            <div class="dci-card-right-column">
                                <div class="dci-card-content-section">
                                    <h3 style="color: #01FFB4">Vida financiera</h3>
                                    <div class="dci-vida-financiera-content" style="color:#fff">${vidaFinancieraContent}</div>
                                </div>

                                <div class="dci-card-metricas">
                                    <div class="dci-metrica-item">
                                        <div class="dci-metrica-title">Gestión</div>
                                        <div class="dci-metrica-bar">
                                            <div class="dci-metrica-fill" style="width: ${metricas.gestion}%; background-color: ${titleColor}"></div>
                                        </div>
                                        <div class="dci-metrica-labels">
                                            <span>Control total</span>
                                            <span>Indiferencia</span>
                                        </div>
                                    </div>

                                    <div class="dci-metrica-item">
                                        <div class="dci-metrica-title">Visión</div>
                                        <div class="dci-metrica-bar">
                                            <div class="dci-metrica-fill" style="width: ${metricas.vision}%; background-color: ${titleColor}"></div>
                                        </div>
                                        <div class="dci-metrica-labels">
                                            <span>Idealista</span>
                                            <span>Realista</span>
                                        </div>
                                    </div>

                                    <div class="dci-metrica-item">
                                        <div class="dci-metrica-title">Prioridades</div>
                                        <div class="dci-metrica-bar">
                                            <div class="dci-metrica-fill" style="width: ${metricas.prioridades}%; background-color: ${titleColor}"></div>
                                        </div>
                                        <div class="dci-metrica-labels">
                                            <span>Futuro</span>
                                            <span>Presente</span>
                                        </div>
                                    </div>

                                    <div class="dci-metrica-item">
                                        <div class="dci-metrica-title">Actitud</div>
                                        <div class="dci-metrica-bar">
                                            <div class="dci-metrica-fill" style="width: ${metricas.actitud}%; background-color: ${titleColor}"></div>
                                        </div>
                                        <div class="dci-metrica-labels">
                                            <span>Pasiva</span>
                                            <span>Activa</span>
                                        </div>
                                    </div>

                                    <div class="dci-metrica-item">
                                        <div class="dci-metrica-title">Riesgo</div>
                                        <div class="dci-metrica-bar">
                                            <div class="dci-metrica-fill" style="width: ${metricas.riesgo}%; background-color: ${titleColor}"></div>
                                        </div>
                                        <div class="dci-metrica-labels">
                                            <span>Bajo</span>
                                            <span>Alto</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                // Añadir el popup al contenedor
                popupContainer.appendChild(popup);

                // Configurar tooltips en las métricas
                setupMetricasTooltips(popup, cardTooltips);

                // Configurar el cierre del popup
                const closeButton = popup.querySelector(".dci-popup-close");
                closeButton.addEventListener("click", function() {
                    closePopup(popup);
                });

                // Cerrar el popup al hacer clic en el overlay (fuera del contenido)
                popup.addEventListener("click", function(e) {
                    if (e.target === popup) {
                        closePopup(popup);
                    }
                });

                // Si hay un elemento Lottie, clonarlo en el popup
                if (lottieEl) {
                    const lottieContainer = popup.querySelector(".dci-card-illustration");
                    const lottieClone = lottieEl.cloneNode(true);
                    lottieClone.style.width = "50%";
                    lottieClone.style.minHeight = "200px";
                    lottieClone.setAttribute("style", "width: 50% !important; min-height: 200px !important;");
                    lottieContainer.innerHTML = "";
                    lottieContainer.appendChild(lottieClone);
                }
            }

            // Mostrar el popup
            popup.classList.add("active");

            // Añadir animación de entrada
            const popupContent = popup.querySelector(".dci-popup-content");
            setTimeout(() => {
                popupContent.classList.add("dci-bounce-animation");
            }, 10);

            // Prevenir el scroll del body
            document.body.style.overflow = "hidden";

            // Cerrar el popup con ESC
            document.addEventListener("keydown", function escHandler(e) {
                if (e.key === "Escape" && popup.classList.contains("active")) {
                    closePopup(popup);
                    document.removeEventListener("keydown", escHandler);
                }
            });
        }

        // Función para cerrar el popup
        function closePopup(popup) {
            const popupContent = popup.querySelector(".dci-popup-content");
            popupContent.classList.remove("dci-bounce-animation");
            popup.classList.remove("active");

            // Restaurar el scroll del body
            document.body.style.overflow = "";
        }
    });
    ',
        "before",
    );
}
add_action("wp_enqueue_scripts", "dci_popup_enqueue_scripts");
?>
