<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Level editor</title>
    <style>
        /* Import des polices */
        @import url('https://fonts.googleapis.com/css?family=Space%20Grotesk:700|Space%20Grotesk:400');
        
        :root {
            --blue-background: #000e2c;
            --text-color: #ccc;
            --blue: #4D8AFF;
            --red: #FF6565;
            --green: #5BFF89;
            --orange: #FF6D1B;
            --purple: #9C27B0;
            --accent: #4D8AFF;
        }
        
        * {
            box-sizing: border-box;
            font-family: 'Space Grotesk', sans-serif;
        }
        
        body {
            font-family: 'Space Grotesk', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            background-color: #FBFBF9;  /* Corrigé pour correspondre à play.php */
            color: #0A1539;  /* Corrigé pour correspondre à play.php */
            margin: 0;
            height: 100vh;
            overflow: auto ;  /* Supprime toute scrollbar */
            scrollbar-width: none;  /* Pour Firefox */
            -ms-overflow-style: none;  /* Pour Internet Explorer et Edge */
        }

        
        /* Masque également les scrollbars pour Webkit (Chrome, Safari, etc.) */
        html::-webkit-scrollbar {
            width:0px;
        }
        
        h1 {
            color: #0A1539;  /* Corrigé pour correspondre à play.php */
            margin-bottom: 20px;  /* Réduit pour économiser l'espace vertical */
            font-size: 1.8rem;  /* Réduit pour s'adapter à l'iframe */
            letter-spacing: 1px;
        }
        
        .main-controls {
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }
        
        .solver-controls {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            margin-top: 10px;
        }
        
        .action-btn {
            height: 40px;
            padding: 0 15px;
            font-size: 0.85rem;
            white-space: nowrap;
        }
        
        .solution-container {
            margin-top: 15px;
            width: 100%;
            max-width: 600px;
            background-color: rgba(10, 21, 57, 0.05);
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }
        
        #solution-text {
            margin: 15px 0;
            font-family: monospace;
            background: #f2f2f2;
            padding: 10px;
            border-radius: 8px;
            width: 100%;
            color: #0A1539;
            text-align: center;
        }
        
        .speed-control {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #0A1539;
        }
        
        .tips {
            display: flex;
            justify-content: center;
            margin-top: 10px;
        }
        
        .game-container {
            position: relative;
            width: 80vmin;
            max-width: 600px;
            background-color: rgba(10, 21, 57, 0.05); /* Fond légèrement bleuté */
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            padding: 20px;
            box-sizing: border-box;
            margin-bottom: 30px;
            border: 1px solid rgba(10, 21, 57, 0.1);
        }
        
        .grid-config {
            margin-bottom: 5px; /* Réduit de 20px à 5px */
            display: flex;
            gap: 15px;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .grid-config input {
            width: 70px;
            padding: 10px;
            text-align: center;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            color: #0A1539;
            font-size: 1em;
        }
        
        .size-warning {
            color: #666;
            font-size: 0.8em;
            text-align: center;
            margin-top: 4px;
        }
        
        .grid {
            display: grid;
            width: 100%;
            height: 100%;
            gap: 2px;
            border-radius: 6px;
            overflow: hidden;
            background-color: #e9ecf2;
            padding: 2px;
        }
        
        .cell {
            background-color: white; /* Fond blanc pour les cellules */
            display: flex;
            justify-content: center;
            align-items: center;
            user-select: none;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(10, 21, 57, 0.2); /* Bordure plus visible */
            aspect-ratio: 1;
            transition: all 0.2s ease;
        }
        
        .cell.wall {
            background-color: #333;
        }
        
        .cell.dragover {
            outline: 2px dashed var(--green);
        }
        
        .player {
            background-size: cover;
            width: 100%;
            height: 100%;
            position: absolute;
            background-image: url("../sprites/sprite.png");
            background-size: cover;
            background-repeat: no-repeat;
            z-index: 2;
        }
        
        .tp {
            background-image: url("../sprites/teleporter.gif");
            background-size: cover;
            width: 100%;
            height: 100%;
            position: absolute;
        }
        
        .visited {
            background-color: rgba(0, 14, 44, 0.15); /* Plus visible */
        }
        
        .path {
            background-color: var(--blue);
        }
        
        .hole {
            background-color: var(--red);
        }
        
        .controls {
            margin-top: 25px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        button {
            padding: 10px 20px;
            background-color: #0A1539;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            transition: transform 0.2s ease, background-color 0.2s ease;
        }
        
        button:hover {
            transform: scale(1.05);
            background-color: #1a2b5d;
        }
        
        button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        #toolbar {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        #toolbar div {
            color: #fff;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: grab;
            font-size: 14px;
            min-width: 60px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        
        #toolbar div:hover {
            transform: scale(1.05);
        }
        
        #toolbar div[data-type="player"] {
            background-color: var(--orange);
        }
        
        #toolbar div[data-type="wall"] {
            background-color: #333;
        }
        
        #toolbar div[data-type="tp"] {
            background-color: var(--purple);
        }
        
        #toolbar div[data-type="path"] {
            background-color: var(--blue);
        }
        
        #toolbar div[data-type="hole"] {
            background-color: var(--red);
        }
        
        .selected {
            transform: scale(1.1) !important;
            box-shadow: 0 0 12px rgba(255, 255, 255, 0.3) !important;
        }
        
        .preview-mode {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 21, 57, 0.95); /* Opacité augmentée à 0.95 */
            display: none;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            pointer-events: none;
            z-index: 10; /* S'assurer qu'il est au-dessus de tout */
            border-radius: 12px; /* Même rayon que le conteneur */
            overflow: hidden;
            backdrop-filter: blur(3px); /* Effet de flou pour une meilleure séparation visuelle */
            transition: all 0.3s ease; /* Animation de transition */
        }
        
        /* Style pour la grille en mode preview */
        #preview-grid {
            width: 95% !important;
            height: 95% !important;
            background: #FBFBF9;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            padding: 10px;
            gap: 2px;
        }
        
        /* Amélioration des cellules en mode preview */
        #preview-grid .cell {
            border: 1px solid rgba(10, 21, 57, 0.15);
            border-radius: 4px;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        
        /* Indication visuelle pour le mode preview */
        .preview-header {
            position: absolute;
            top: 10px;
            left: 0;
            width: 100%;
            text-align: center;
            color: white;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            pointer-events: none;
            z-index: 11;
        }
        
        /* Style pour la cellule tip-path amélioré */
        .tip-path {
            outline: 3px dashed var(--green) !important;
            box-shadow: 0 0 10px var(--green) !important;
            animation: pulse 1.5s infinite;
            z-index: 5;
        }
        
        /* Animation de pulsation pour les tips */
        @keyframes pulse {
            0% { box-shadow: 0 0 5px var(--green); }
            50% { box-shadow: 0 0 15px var(--green); }
            100% { box-shadow: 0 0 5px var(--green); }
        }
        
        .error-message {
            color: var(--red);
            margin-bottom: 5px; /* Réduit également cette marge */
            font-weight: bold;
            min-height: 15px; /* Réduit la hauteur minimale */
        }
        
        .instructions {
            margin-top: 30px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 15px 25px;
            max-width: 600px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .instructions p {
            margin: 8px 0;
            color: var(--text-color);
        }
        
        .instructions strong {
            color: white;
        }
        
        a {
            color: var(--blue);
            text-decoration: none;
            transition: color 0.2s ease;
        }
        
        a:hover {
            color: var(--green);
            text-decoration: underline;
        }
        
        span a {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: var(--blue);
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: bold;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
        
        span a:hover {
            background-color: var(--green);
            color: white;
            text-decoration: none;
            transform: translateY(-2px);
        }
        
        .size-input-container {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 100px;
            margin: 0 auto;
        }
        
        #grid-size {
            width: 100%;
            padding: 10px;
            padding-right: 40px; /* Espace pour le bouton */
            text-align: center;
            background-color: #f2f2f2;
            border: 1px solid #ddd;
            border-radius: 6px;
            color: #0A1539;
            font-size: 1em;
            box-sizing: border-box;
            height: 40px;
        }

        .controls-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        
        .history-btn {
            width: 40px;
            height: 40px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2em;
            background-color: var(--accent);
            border-radius: 6px;
        }
        
        .history-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .generate-btn {
            position: absolute;
            right: 0;
            top: 0;
            height: 40px; /* Hauteur fixe identique à l'input */
            width: 36px;
            background-color: var(--accent);
            color: white;
            border: none;
            border-radius: 0 6px 6px 0;
            cursor: pointer;
            font-size: 1.2em;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0; /* Supprime tout padding par défaut */
        }
        
        .generate-btn svg {
            width: 18px;
            height: 18px;
            stroke: white;
            fill: none;
        }
        
        .ionicon-fill-none {
            fill: none;
            background-color: white;
        }

        .history-controls {
            display: flex;
            gap: 5px;
            justify-content: center;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="grid-config">
            <button id="undo-btn" title="Ctrl+Z" class="history-btn">↺</button>
            <div class="size-input-container">
                <input type="number" id="grid-size" placeholder="Taille" value="10" min="5" max="15">
                <button onclick="generateGrid()" class="generate-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="ionicon" viewBox="0 0 512 512"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="48" d="M184 112l144 144-144 144" class="ionicon-fill-none"></path></svg>
                </button>
            </div>
            <button id="redo-btn" title="Ctrl+Y" class="history-btn">↻</button>
    </div>
    
    <div class="error-message" id="error-message"></div>
    
    <div class="game-container">
        <div class="grid" id="grid"></div>
        <div class="preview-mode">Preview mode</div>
    </div>

    <div id="toolbar"></div>
 
    
    <div class="controls">
        <div class="main-controls">
            <button id="upload">Upload level</button>
            <button id="toggle-preview">Preview</button>
            <button id="run-solver">Run the solver</button>
        </div>
        <div class="solver-controls">
            <!-- <div id="solution-container" style="display:none;" class="solution-container">
                <div class="solution-display">
                    <div class="solution-controls">
                        <button id="run-solution">Execute Solution</button>
                        <button id="stop-solution" style="display:none">Stop Execution</button>
                        <div class="speed-control">
                            <label for="solution-speed">Speed: </label>
                            <input type="range" id="solution-speed" min="0.5" max="2" step="0.1" value="1">
                            <span id="speed-value">1x</span>
                        </div>
                    </div>
                    <p id="solution-text"></p>
                </div>
            </div> -->
        </div>
    </div>

    <script>
    let selectedElement = null;
    let isEditing = false;
    let isPreviewMode = false;
    let history = [];
    let currentHistoryIndex = -1;
    const MAX_HISTORY = 50;
    let ROWS = 10;
    let COLS = 10;
    let currentPlayerCell = null;
    let isRestoringState = false;
    let executionStopped = false;
    let currentSpeed = 1;

    const ELEMENTS = [
        { type: "player", label: "Player", color: "#FF5722" },
        { type: "wall", label: "Wall", color: "#333" },
        { type: "tp", label: "Portal", color: "#9C27B0" },
        { type: "path", label: "Path", color: "#2196F3" },
        { type: "hole", label: "Hole", color: "red" }
    ];

    function initToolbar() {
        const toolbar = document.getElementById('toolbar');
        toolbar.innerHTML = '';
        ELEMENTS.forEach(el => {
            const btn = document.createElement('div');
            btn.textContent = el.label;
            btn.draggable = true;
            btn.style.background = el.color;
            btn.dataset.type = el.type;

            btn.addEventListener('dragstart', e => {
                e.dataTransfer.setData('element-type', el.type);
            });

            btn.addEventListener('click', () => {
                if (el.type === 'player' || el.type === 'tp') {
                    alert(el.label + ' must be placed by drag and drop or long press on mobile.');
                    return; 
                }
                
                // AJOUT DE CE CODE MANQUANT : mise à jour de la sélection pour les autres éléments
                selectedElement = selectedElement === el.type ? null : el.type;
                toolbar.querySelectorAll('div').forEach(d => d.classList.remove('selected'));
                if(selectedElement) btn.classList.add('selected');
            });

            toolbar.appendChild(btn);
        });
    }   function handleCellInteraction(cell) {
        const currentElement = cell.dataset.element;
        //const errorMessage = document.getElementById('error-message');
        //if (errorMessage) errorMessage.textContent = '';

        // Ne pas permettre le placement de player ou tp par clic
        if(selectedElement === 'player' || selectedElement === 'tp') {
            alert('Player and teleporters must be placed by drag and drop or long press on mobile.');
            return;
        }

        // Suppression si même élément sélectionné
        if(selectedElement && currentElement === selectedElement) {
            saveHistory();
            cell.innerHTML = '';
            cell.classList.remove('wall', 'path', 'hole');
            delete cell.dataset.element;
            return;
        }

        if(selectedElement) {
            const type = selectedElement;

            saveHistory();

            // Placement de l'élément
            cell.innerHTML = '';
            cell.classList.remove('wall', 'path', 'hole');
            delete cell.dataset.element;

            cell.dataset.element = type;

            switch(type) {
                case "wall": cell.classList.add('wall'); break;
                case "path": cell.classList.add('path'); break;
                case "hole": cell.classList.add('hole'); break;
            }
        } else if(!selectedElement && !isPreviewMode) {
            // Suppression par clic sans sélection
            saveHistory();
            if (cell.dataset.element === 'player') currentPlayerCell = null;
            cell.innerHTML = '';
            cell.classList.remove('wall', 'player', 'tp', 'path', 'hole');
            delete cell.dataset.element;
        }
    }

    function handleMouseDown(e) {
        if(isPreviewMode) return;
        isEditing = true;
        handleCellInteraction(this);
    }

    function handleMouseOver(e) {
        if(isEditing && selectedElement && !isPreviewMode) {
            handleCellInteraction(this);
        }
    }

    function handleMouseUp() {
        isEditing = false;
    }

    function onDropElement(e) {
        e.preventDefault();
        const type = e.dataTransfer.getData('element-type');
        if (!type) return;

        //const errorMessage = document.getElementById('error-message');
        //if (errorMessage) errorMessage.textContent = '';
        this.classList.remove('dragover');

        // Validation joueur unique
        if (type === 'player') {
            if (currentPlayerCell && currentPlayerCell !== this) {
                alert('Only one player allowed.');
                return;
            }
        }

        // Validation téléporteurs max 2
        if (type === 'tp') {
            const currentTPs = document.querySelectorAll('[data-element="tp"]');
            const wasTP = this.dataset.element === 'tp';
            const newTPCount = currentTPs.length - (wasTP ? 1 : 0) + 1;
            if (newTPCount > 2) {
                alert('Max 2 teleporters allowed.');
                return;
            }
        }

        saveHistory();

        this.innerHTML = '';
        this.classList.remove('wall', 'player', 'tp', 'path', 'hole');
        delete this.dataset.element;

        this.dataset.element = type;

        switch(type) {
            case "player":
                if(currentPlayerCell) {
                    currentPlayerCell.innerHTML = '';
                    delete currentPlayerCell.dataset.element;
                }
                currentPlayerCell = this;
                const playerDiv = document.createElement('div');
                playerDiv.className = 'player';
                this.appendChild(playerDiv);
                break;
            case "wall": this.classList.add('wall'); break;
            case "tp":
                const tpDiv = document.createElement('div');
                tpDiv.className = 'tp';
                this.appendChild(tpDiv);
                break;
            case "path": this.classList.add('path'); break;
            case "hole": this.classList.add('hole'); break;
        }
    }

    function generateGrid(savingHistory = true) {
        if(savingHistory && !isRestoringState) saveHistory();

        // Utilise la même valeur pour les lignes et les colonnes
        const gridSize = Math.max(5, Math.min(15, parseInt(document.getElementById('grid-size').value) || 10));
        ROWS = gridSize;
        COLS = gridSize;

        document.getElementById('grid-size').value = gridSize;

        const grid = document.getElementById('grid');
        grid.innerHTML = '';
        currentPlayerCell = null;
        document.getElementById('error-message').textContent = '';

        grid.style.gridTemplateColumns = `repeat(${COLS}, 1fr)`;
        grid.style.gridTemplateRows = `repeat(${ROWS}, 1fr)`;

        for(let i = 0; i < ROWS; i++) {
            for(let j = 0; j < COLS; j++) {
                const cell = document.createElement('div');
                cell.className = 'cell';
                cell.dataset.row = i;
                cell.dataset.col = j;

                cell.onmousedown = handleMouseDown;
                cell.onmouseover = handleMouseOver;
                cell.onclick = function() {
                    if (!selectedElement && !isPreviewMode) handleCellInteraction(this);
                };

                cell.ondragover = function(e) {
                    e.preventDefault();
                    this.classList.add('dragover');
                };

                cell.ondragleave = function(e) {
                    this.classList.remove('dragover');
                };

                cell.ondrop = onDropElement;

                grid.appendChild(cell);
            }
        }

        selectedElement = null;
        isEditing = false;
        document.querySelectorAll('#toolbar div').forEach(el => el.classList.remove('selected'));
        updateHistoryButtons();
    }

    function getCurrentState() {
        return {
            rows: ROWS,
            cols: COLS,
            cells: Array.from(document.querySelectorAll('.cell')).map(cell => ({
                element: cell.dataset.element || null,
                html: cell.innerHTML
            }))
        };
    }

    function statesAreEqual(a, b) {
        if (!a || !b) return false;
        if (a.rows !== b.rows || a.cols !== b.cols) return false;
        if (a.cells.length !== b.cells.length) return false;
        for (let i = 0; i < a.cells.length; i++) {
            if (a.cells[i].element !== b.cells[i].element || a.cells[i].html !== b.cells[i].html) return false;
        }
        return true;
    }

    function saveHistory(force = false) {
        const state = getCurrentState();
        // Ne pas empiler si l'état est identique au dernier
        if (!force && history.length && statesAreEqual(history[history.length - 1], state)) return;
        // Tronquer l'historique si on a fait undo puis une action
        history = history.slice(0, currentHistoryIndex + 1);
        history.push(state);
        if(history.length > MAX_HISTORY) history.shift();
        currentHistoryIndex = history.length - 1;
        updateHistoryButtons();
    }

    function restoreState(state) {
        isRestoringState = true;
        ROWS = state.rows;
        COLS = state.cols;
        // Mettre à jour l'input avec la valeur (puisque c'est une grille carrée, on utilise rows ou cols)
        document.getElementById('grid-size').value = ROWS;

        // Génère la grille sans sauvegarder l'historique
        generateGrid(false);

        currentPlayerCell = null;
        const cells = document.querySelectorAll('.cell');
        state.cells.forEach((cellState, index) => {
            const cell = cells[index];
            // Nettoyage
            cell.innerHTML = '';
            cell.classList.remove('wall', 'player', 'tp', 'path', 'hole');
            delete cell.dataset.element;            if(cellState.element) {
                cell.dataset.element = cellState.element;
                switch(cellState.element) {
                    case 'player':
                        const playerDiv = document.createElement('div');
                        playerDiv.className = 'player';
                        cell.appendChild(playerDiv);
                        currentPlayerCell = cell;
                        break;                    case 'tp':
                        const tpDiv = document.createElement('div');
                        tpDiv.className = 'tp';
                        cell.appendChild(tpDiv);
                        break;
                    case 'path':
                        cell.classList.add('path');
                        break;
                    case 'wall':
                        cell.classList.add('wall');
                        break;
                    case 'hole':
                        cell.classList.add('hole');
                        break;
                }
            }
        });
        isRestoringState = false;
    }

    function updateHistoryButtons() {
        document.getElementById('undo-btn').disabled = currentHistoryIndex <= 0;
        document.getElementById('redo-btn').disabled = currentHistoryIndex >= history.length - 1;
    }

    function togglePreviewMode() {
        isPreviewMode = !isPreviewMode;
        document.querySelector('.preview-mode').style.display = isPreviewMode ? 'flex' : 'none';
        document.getElementById('toggle-preview').textContent =
            isPreviewMode ? 'Exit preview' : 'Preview';
        if(isPreviewMode) {
            selectedElement = null;
            document.querySelectorAll('#toolbar div').forEach(el => el.classList.remove('selected'));
        }
    }

    async function uploadLevel() {
        const levelName = prompt("Level name: ");
        if (!levelName) return;

        // Sécurisation du nom du niveau (lettres et espaces)
        const securedName = levelName.replace(/[^a-zA-Z0-9\s]/g, '');
        if (securedName.length < 3) return alert("Level name must be at least 3 characters long");
        if (securedName.length > 25) return alert("Level name must be less than 25 characters long");

        const cells = document.querySelectorAll(".cell");
        const tabdata = [];
        let hasPlayer = false;
        const teleporters = [];
        let hasPath = false;

        cells.forEach(cell => {
            const elementType = cell.dataset.element;
            let code = -1;

            switch(elementType) {
                case "player": code = 5; hasPlayer = true; break;
                case "wall": code = 2; break;
                case "tp": code = 3; teleporters.push(cell); break;
                case "path": code = 1; hasPath = true; break;
                case "hole": code = 4; break;
                default: code = -1; // Cellule vide
            }
            tabdata.push(code);
        });

        // Validations
        if (!hasPlayer) return alert("You can't play without a player!");
        if (!hasPath) return alert("Add at least one path!");
        if (teleporters.length > 2) return alert("Too much teleporters!");
        if (teleporters.length === 1) return alert("Add another teleporter!");

        try {
            const solution = await runSolver();
            if (!solution || solution === "No solution found") {
                return alert("No solution found for this level. Make sure the player can reach all paths.");
            }

            // Structure des données adaptée pour le script PHP
            // Ici on met les dimensions directement au format que le serveur attend
            const fullData = [ROWS, COLS, ...tabdata];
            const levelData = {
                data: fullData,
                solution: solution,
                minmoves: solution.length,
                name: securedName
            };

            // console.log("Sending data to server:", levelData);

            try {
                const response = await fetch("../scripts/upload.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify(levelData)
                });

                if (!response.ok) {
                    const errorText = await response.text();
                    console.error("Server response error:", errorText);
                    throw new Error(`Server error: ${response.status}`);
                }

                const text = await response.text();
                // console.log("Server response:", text);
                
                let result;
                try {
                    result = JSON.parse(text);
                } catch (e) {
                    console.error("Server response is not valid JSON:", text);
                    return alert("Server error: Invalid response format");
                }
                
                if (result.success) {
                    alert("Your level has been uploaded!");
                } else {
                    throw new Error(result.message || "Error while uploading level");
                }
            } catch (error) {
                console.error("Error:", error);
                alert("Error while uploading level: " + error.message);
            }
        } catch (error) {
            console.error("Error:", error);
            alert("Error running solver: " + error.message);
        }
    }

    function isGridNotEmpty() {
        return Array.from(document.querySelectorAll('.cell')).some(cell => cell.dataset.element);
    }

    // window.addEventListener('beforeunload', function(e) {
    //     if (isGridNotEmpty()) {
    //         e.preventDefault();
    //         e.returnValue = "Are you sure? Your grid will not be saved.";
    //         return "Are you sure? Your grid will not be saved.";
    //     }
    // });

    document.addEventListener('DOMContentLoaded', () => {
        initToolbar();
        initMobileInteractions(); // Ajouter cette ligne
        generateGrid(false);

        saveHistory(true);
        document.getElementById('upload').addEventListener('click', uploadLevel);
        
        const stopSolutionBtn = document.getElementById('stop-solution');
        if (stopSolutionBtn) {
            stopSolutionBtn.addEventListener('click', () => {
                executionStopped = true;
                previewIsMoving = false; // Essayer de forcer l'arrêt de l'animation en cours
                
                const mainRunSolverBtn = document.getElementById('run-solver');
                if (mainRunSolverBtn) mainRunSolverBtn.disabled = false;
                
                stopSolutionBtn.style.display = 'none';
            });
        }

        // Vérification de l'existence de l'élément avant d'ajouter l'écouteur d'événements
        const newGameBtn = document.getElementById('new-game');
        if (newGameBtn) {
            newGameBtn.addEventListener('click', () => {
                if(confirm("Do you want to create a new grid?")) generateGrid();
            });
        }
        
        document.getElementById('toggle-preview').addEventListener('click', togglePreviewMode);
        document.getElementById('undo-btn').addEventListener('click', () => {
            if(currentHistoryIndex > 0) {
                currentHistoryIndex--;
                restoreState(history[currentHistoryIndex]);
            }
        });
        document.getElementById('redo-btn').addEventListener('click', () => {
            if(currentHistoryIndex < history.length - 1) {
                currentHistoryIndex++;
                restoreState(history[currentHistoryIndex]);
            }
        });

        document.getElementById('run-solver').addEventListener('click', async () => {
            if (!isPreviewMode) {
                alert("You must be in preview mode to run the solver.");
                return;
            }
            
            // Check if the grid has any paths left
            const hasPathsLeft = previewPlayground.flat().some(cell => cell === 1);
            if (!hasPathsLeft) {
                alert("All paths have already been colored! The level is complete.");
                return;
            }

            const solutionContainer = document.getElementById('solution-container');
            if (solutionContainer) solutionContainer.style.display = 'block';

            try {
                const solution = await runSolver();
                if (solution === "COMPLETE") {
                    // Level is already complete, handled by runSolver
                } else if (solution && solution !== "No solution found" && solution !== "No path found.") {
                    await executeSolution(solution);
                } else {
                    alert("No solution could be found or executed.");
                    if (solutionContainer) solutionContainer.style.display = 'none';
                }
            } catch (error) {
                console.error("Error during solver or execution:", error);
                alert("An error occurred: " + error.message);
                if (solutionContainer) solutionContainer.style.display = 'none';
            }
        });

        document.addEventListener('mouseup', handleMouseUp);
        document.addEventListener('keydown', (e) => {
            if(e.ctrlKey && e.key === 'z') {
                e.preventDefault();
                document.getElementById('undo-btn').click();
            }
            if(e.ctrlKey && e.key === 'y') {
                e.preventDefault();
                document.getElementById('redo-btn').click();
            }
        });

        let touchStartX = 0;
        let touchStartY = 0;
        let touchEndX = 0;
        let touchEndY = 0;
        const swipeThreshold = 50; // Distance minimale pour un swipe valide (en pixels)
        const grid = document.getElementById('grid');

        // Configuration des écouteurs tactiles
        grid.addEventListener('touchstart', function(e) {
            // Vérification plus spécifique pour le slider
            if (e.target.closest('#volume-slider') || 
                e.target.closest('#sound-dropdown') || 
                isAnyDropdownOpen()) {
                return; // Ne pas traiter les touches sur le slider ou dans les dropdowns
            }
            touchStartX = e.changedTouches[0].screenX;
            touchStartY = e.changedTouches[0].screenY;
        }, { passive: true }); // Ajout de l'option passive

        grid.addEventListener('touchend', function(e) {
            // Vérifier si le touch provient du slider ou du dropdown
            if (e.target.closest('#volume-slider') || 
                e.target.closest('#sound-dropdown') || 
                isAnyDropdownOpen()) {
                return; // Ne pas traiter les touches sur le slider ou dans les dropdowns
            }
            touchEndX = e.changedTouches[0].screenX;
            touchEndY = e.changedTouches[0].screenY;
            handleSwipe();
        }, false);

        // Empêcher le défilement de page pendant le jeu
        grid.addEventListener('touchmove', function(e) {
            if (e.target.closest('#volume-slider') || 
                e.target.closest('#sound-dropdown')) {
                return; // Laisser le comportement normal pour le slider
            }
            // Empêcher le défilement de la page pendant le jeu
            e.preventDefault();
        }, { passive: false });

        // Fonction pour déterminer la direction du swipe
        function handleSwipe() {
            if (isAnyDropdownOpen() || !isPreviewMode) return;
            const xDiff = touchEndX - touchStartX;
            const yDiff = touchEndY - touchStartY;
            
            // S'assurer que le swipe est suffisamment long
            if (Math.abs(xDiff) < swipeThreshold && Math.abs(yDiff) < swipeThreshold) {
                return; // Swipe trop court, ignorer
            }
            
            // Déterminer si le swipe est plus horizontal que vertical
            if (Math.abs(xDiff) > Math.abs(yDiff)) {
                if (xDiff > 0) {
                    // Swipe vers la droite
                    previewSlide('right'); // Utiliser previewSlide au lieu de slide
                } else {
                    // Swipe vers la gauche
                    previewSlide('left'); // Utiliser previewSlide au lieu de slide
                }
            } else {
                if (yDiff > 0) {
                    // Swipe vers le bas
                    previewSlide('down'); // Utiliser previewSlide au lieu de slide
                } else {
                    // Swipe vers le haut
                    previewSlide('up'); // Utiliser previewSlide au lieu de slide
                }
            }
        }
    });


    // --- PREVIEW MODE JOUABLE ---

   let previewState = null;
    let previewPlayer = null;
    let previewPlayground = null;
    let previewRows = 0;
    let previewCols = 0;
    let previewTPs = [];    let previewIsMoving = false;
    let previewGridDiv = null;
    let previewMoves = 0;

        function startPreviewMode() {
        const state = getCurrentState();
        previewRows = state.rows;
        previewCols = state.cols;
        previewPlayground = [];
        previewTPs = [];
        previewPlayer = null;
        previewMoves = 0; // Réinitialiser les mouvements

        // CORRECTION : Vérifier explicitement la présence d'un joueur avant de commencer
        const playerCell = document.querySelector('[data-element="player"]');
        if (!playerCell) {
            alert("No player on grid!");
            return false;
        }

        let idx = 0;
        for (let i = 0; i < previewRows; i++) {
            const row = [];
            for (let j = 0; j < previewCols; j++) {
                const cell = state.cells[idx++];
                let type = -1;
                
                // CORRECTION : Vérifier les attributs de cellule correctement
                switch(cell.element) {
                    case 'player': 
                        type = 5; 
                        previewPlayer = {row: i, col: j}; 
                        // console.log("Player found at:", i, j);
                        break;
                    case 'wall': type = 2; break;
                    case 'tp': type = 3; previewTPs.push({row: i, col: j}); break;
                    case 'path': type = 1; break;
                    case 'hole': type = 4; break;
                    default: type = -1;
                }
                row.push(type);
            }
            previewPlayground.push(row);
        }

        // VALIDATION DES TÉLÉPORTEURS
        if (previewTPs.length === 2) {
            const tp1 = previewTPs[0];
            const tp2 = previewTPs[1];
            let isTrapped = false;

            // Vérifier la même ligne
            if (tp1.row === tp2.row) { 
                let allTraversableBetween = true; 
                for (let c = Math.min(tp1.col, tp2.col) + 1; c < Math.max(tp1.col, tp2.col); c++) {
                    const cellType = previewPlayground[tp1.row][c];
                    if (cellType !== 1 && cellType !== -1) {
                        allTraversableBetween = false;
                        break;
                    }
                }
                if (allTraversableBetween) {
                    isTrapped = true;
                }
            } 
            // Vérifier la même colonne
            else if (tp1.col === tp2.col) { 
                let allTraversableBetween = true; 
                for (let r = Math.min(tp1.row, tp2.row) + 1; r < Math.max(tp1.row, tp2.row); r++) {
                    const cellType = previewPlayground[r][tp1.col];
                    if (cellType !== 1 && cellType !== -1) {
                        allTraversableBetween = false;
                        break;
                    }
                }
                if (allTraversableBetween) {
                    isTrapped = true;
                }
            }

            if (isTrapped) {
                alert("Invalid teleporter configuration: Teleporters on the same line/column are considered invalid if they are adjacent, or if they are non-adjacent and separated only by paths and/or empty cells.");
                return false; // Indiquer l'échec
            }
        }
        // FIN DE LA VALIDATION DES TÉLÉPORTEURS

        // Si toutes les validations précédentes sont passées :
        const previewModeDiv = document.querySelector('.preview-mode');
        if (!previewModeDiv) {
            // console.error(".preview-mode element not found!");
            alert("Preview mode UI element is missing. Cannot start preview."); // Alerter si l'élément UI critique manque
            return false;
        }
        
        // Affiche la grille jouable dans .preview-mode
        renderPreviewGrid(); // renderPreviewGrid met à jour l'innerHTML de .preview-mode (ou de son conteneur interne)
        
        // Maintenant, rendre .preview-mode visible car tout est prêt
        previewModeDiv.style.display = 'flex';
        previewModeDiv.style.pointerEvents = 'auto';
        previewModeDiv.tabIndex = 0; // Pour focus clavier
        previewModeDiv.focus();

        // Ajoute la gestion du clavier
        document.addEventListener('keydown', previewKeyHandler);
        
        // Ajouter des événements tactiles au conteneur de prévisualisation
        const container = document.querySelector('.preview-mode');
        
        container.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
            touchStartY = e.changedTouches[0].screenY;
        }, { passive: true });
        
        container.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            touchEndY = e.changedTouches[0].screenY;
            handleSwipe();
        });
        
        container.addEventListener('touchmove', function(e) {
            // Empêcher le défilement de la page pendant le jeu
            e.preventDefault();
        }, { passive: false });
        
        return true; // Indiquer le succès
    }

    function stopPreviewMode() {
        const container = document.querySelector('.preview-mode');
        
        // Supprimer les gestionnaires d'événements
        container.removeEventListener('touchstart', function(){});
        container.removeEventListener('touchend', function(){});
        container.removeEventListener('touchmove', function(){});
        
        document.querySelector('.preview-mode').innerHTML = "Preview mode";
        document.querySelector('.preview-mode').style.display = 'none';
        document.querySelector('.preview-mode').style.pointerEvents = 'none';
        document.removeEventListener('keydown', previewKeyHandler);
    }

    function renderPreviewGrid() {
        const container = document.querySelector('.preview-mode');
        container.innerHTML = '';
        const grid = document.createElement('div');
        grid.style.display = 'grid';
        grid.style.gridTemplateColumns = `repeat(${previewCols}, 1fr)`;
        grid.style.gridTemplateRows = `repeat(${previewRows}, 1fr)`;
        grid.style.width = '80vmin';
        grid.style.height = '80vmin';
        grid.style.margin = 'auto';
        grid.id = 'preview-grid';

        for (let i = 0; i < previewRows; i++) {
            for (let j = 0; j < previewCols; j++) {
                const cell = document.createElement('div');
                cell.className = 'cell';
                cell.style.position = 'relative';
                cell.dataset.row = i;
                cell.dataset.col = j;
                switch (previewPlayground[i][j]) {
                    case 2: cell.classList.add('wall'); break;
                    case 3: cell.classList.add('tp'); break;
                    case 4: cell.classList.add('hole'); break;
                    case 1: cell.classList.add('path'); break;
                    case 0: cell.classList.add('visited'); break;
                }
                if (previewPlayer && previewPlayer.row === i && previewPlayer.col === j) {
                    const playerDiv = document.createElement('div');
                    playerDiv.className = 'player';
                    cell.appendChild(playerDiv);
                }
                grid.appendChild(cell);
            }
        }
        container.appendChild(grid);
        previewGridDiv = grid;
    }

    function previewKeyHandler(e) {
        if (!previewPlayer || previewIsMoving) return;
        let dir = null;
        switch (e.key) {
            case 'ArrowUp': dir = 'up'; break;
            case 'ArrowDown': dir = 'down'; break;
            case 'ArrowLeft': dir = 'left'; break;
            case 'ArrowRight': dir = 'right'; break;
            case 'Escape': togglePreviewMode(); return;
            default: return;
        }
        e.preventDefault();
        previewSlide(dir);
    }   
        function previewSlide(direction) {
        previewIsMoving = true;
        let fallen = false;
        let moved = false; // Indique si un mouvement réel a eu lieu pendant cette glissade

        // Position effective actuelle du joueur pendant la glissade
        let currentEffectiveRow = previewPlayer.row;
        let currentEffectiveCol = previewPlayer.col;

        // Boucle pour simuler la glissade continue
        while (true) {
            let nextStepRow = currentEffectiveRow;
            let nextStepCol = currentEffectiveCol;

            // Calculer la position de la prochaine case dans la direction
            switch (direction) {
                case 'up': nextStepRow--; break;
                case 'down': nextStepRow++; break;
                case 'left': nextStepCol--; break;
                case 'right': nextStepCol++; break;
            }

            // Vérifier les limites de la grille ou un mur
            if (nextStepRow < 0 || nextStepRow >= previewRows || nextStepCol < 0 || nextStepCol >= previewCols ||
                previewPlayground[nextStepRow][nextStepCol] === 2) { // Mur (2)
                break; // La glissade s'arrête ici. currentEffectiveRow/Col est la position finale.
            }

            // Si on arrive ici, le joueur va se déplacer d'au moins une case
            moved = true;

            // Collecter le chemin si la case sur laquelle on se déplace est un chemin (1)
            if (previewPlayground[nextStepRow][nextStepCol] === 1) {
                previewPlayground[nextStepRow][nextStepCol] = 0; // Marquer comme visité (0)
            }

            // Mettre à jour la position effective actuelle vers cette nouvelle case
            currentEffectiveRow = nextStepRow;
            currentEffectiveCol = nextStepCol;

            // Vérifier les cases spéciales à la nouvelle position (currentEffectiveRow/Col)
            
            // Cas: Tombe dans un trou (4)
            if (previewPlayground[currentEffectiveRow][currentEffectiveCol] === 4) {
                fallen = true;
                break; // La glissade s'arrête, le joueur est dans le trou.
            }

            // Cas: Atterrit sur un téléporteur (3)
            if (previewPlayground[currentEffectiveRow][currentEffectiveCol] === 3) {
                const otherTP = previewTPs.find(tp => !(tp.row === currentEffectiveRow && tp.col === currentEffectiveCol));
                if (otherTP) {
                    // Téléportation: mettre à jour la position effective vers celle de l'autre TP
                    currentEffectiveRow = otherTP.row;
                    currentEffectiveCol = otherTP.col;

                    // La glissade continue à partir de la nouvelle position (destination du TP).
                    // Vérifier si la destination du TP est un trou.
                    if (previewPlayground[currentEffectiveRow][currentEffectiveCol] === 4) {
                        fallen = true;
                        break; // La glissade s'arrête, tombé dans un trou via TP.
                    }
                    // Si la destination du TP est un autre TP, la boucle continuera et le gérera.
                    // Si la destination du TP est un chemin, il sera collecté au début de la prochaine itération si le joueur glisse dessus.
                } else {
                    // TP unique sur la carte (devrait être évité par validation) ou erreur. La glissade s'arrête.
                    break;
                }
            }
            // Si ce n'est pas un mur, une limite, un trou ou un TP, la glissade continue.
            // La boucle itère avec la nouvelle position currentEffectiveRow/Col.
        } // Fin de la boucle while(true)

        if (moved) {
            previewMoves++;
            previewPlayer.row = currentEffectiveRow; // Mettre à jour la position finale du joueur
            previewPlayer.col = currentEffectiveCol;

            renderPreviewGrid(); // Re-dessiner la grille avec la nouvelle position et les chemins visités

            setTimeout(() => {
                const allPathsCollected = !previewPlayground.flat().includes(1);

                if (allPathsCollected && !fallen) { // Condition de victoire: tous les chemins collectés ET pas dans un trou
                    alert(`Congratulations! You completed the grid in ${previewMoves} moves!`);
                    previewMoves = 0;
                    togglePreviewMode(); // Quitter le mode preview
                } else if (fallen) {
                    if (allPathsCollected) { // Condition de victoire: tombé dans un trou APRÈS avoir collecté tous les chemins
                        alert(`Congratulations! You completed the grid by falling into a hole in ${previewMoves} moves!`);
                    } else {
                        alert("You fell in a hole!");
                    }
                    previewMoves = 0;
                    togglePreviewMode(); // Quitter le mode preview
                }
                previewIsMoving = false;
            }, 100); // Délai pour que l'utilisateur voie l'état final
        } else {
            previewIsMoving = false; // Aucun mouvement n'a eu lieu
        }
    }

    // --- Intégration au togglePreviewMode ---
    const originalTogglePreviewMode = togglePreviewMode; // This line captures the original function, you can keep it or remove it if not used.
    togglePreviewMode = function() {
        if (!isPreviewMode) { // Si on n'est pas en mode preview, on essaie d'y entrer
            // Vérifier et forcer la détection du joueur si nécessaire
            // if (!document.querySelector('[data-element="player"]') && forceDetectPlayer()) {
            //     console.log("Player was detected visually but not in data attributes, fixed.");
            // }
            
            // Maintenant essayer d'entrer en mode preview
            if (startPreviewMode()) {
                // Succès pour entrer en mode preview
                isPreviewMode = true;
                document.getElementById('toggle-preview').textContent = 'Exit preview';
                // Désélectionne la toolbar en mode preview
                selectedElement = null;
                document.querySelectorAll('#toolbar div').forEach(el => el.classList.remove('selected'));
            } else {
                // Échec pour entrer en mode preview (startPreviewMode a déjà affiché une alerte)
                // isPreviewMode reste false. Le texte du bouton doit rester 'Preview'.
                // Rien à faire de plus ici, car l'état n'a pas été changé en "preview actif".
            }
        } else { // Si on est déjà en mode preview, on essaie d'en sortir
            stopPreviewMode();
            isPreviewMode = false;
            document.getElementById('toggle-preview').textContent = 'Preview';
        }
    };

    async function runSolver() {
            const state = getCurrentState();
    const playgroundArr = [];
    let playerFound = false;
    let playerPos = null;
    let pathCount = 0;
    let rows = state.rows;
    let cols = state.cols;

    if (isPreviewMode && previewPlayer) {
        playerPos = [previewPlayer.row, previewPlayer.col];
        playerFound = true;
        rows = previewRows;
        cols = previewCols;
        
        // Check if all paths have already been collected
        const anyPathsLeft = previewPlayground.flat().some(cell => cell === 1);
        if (!anyPathsLeft) {
            alert("All paths have already been colored! The level is complete.");
            return "COMPLETE"; // Special return value indicating completion
        }
        
        // Create a clean grid for the solver with the current state
        for (let i = 0; i < previewRows; i++) {
            for (let j = 0; j < previewCols; j++) {
                let cellType = previewPlayground[i][j];
                
                // If this is the player position, mark as empty
                if (i === previewPlayer.row && j === previewPlayer.col) {
                    cellType = -1;
                }
                // Convert visited cells (0) back to empty (-1) for solver
                else if (cellType === 0) {
                    cellType = -1;
                }
                
                // Count paths for validation
                if (cellType === 1) {
                    pathCount++;
                }
                
                playgroundArr.push(cellType);
            }
        }
    } else {
        // Original code for non-preview mode
        state.cells.forEach((cell, idx) => {
            let type = -1;
            switch(cell.element) {
                case 'player': 
                    if (!isPreviewMode) {
                        type = 5; 
                        playerPos = [Math.floor(idx/state.cols), idx%state.cols]; 
                        playerFound = true;
                    }
                    break;
                case 'wall': type = 2; break;
                case 'tp': type = 3; break;
                case 'path': type = 1; pathCount++; break;
                case 'hole': type = 4; break;
                default: type = -1;
            }
            playgroundArr.push(type);
        });
    }
        if (!playerFound || !playerPos) {
            // console.error("No player found!");
            return null;
        }

        if (pathCount === 0) {
            // console.error("No paths to collect!");
            return null;
        }

        const formData = new FormData();
        formData.append('current_state', JSON.stringify([state.rows, state.cols, ...playgroundArr]));
        formData.append('statesaved', JSON.stringify(playerPos));

        try {
            const response = await fetch('../scripts/solveur.php', {
                method: 'POST',
                body: formData
            });
            
            if (!response.ok) {
                throw new Error(`Server error: ${response.status} ${response.statusText}`);
            }
            
            const text = await response.text();
            let data;
            
            try {
                data = JSON.parse(text);
            } catch (e) {
                console.error("Server response is not valid JSON:", text);
                throw new Error("Server returned invalid JSON");
            }
            
            if (data.success && data.solution) {
                sessionStorage.setItem("solution", data.solution);
                // document.getElementById('solution-text').textContent = `Solution: ${data.solution}`;
                return data.solution;
            }
            return "No solution found";
        } catch (error) {
            console.error("Error:", error);
            throw error;
        }
    }

    async function executeSolution(solution) {
    executionStopped = false; 
    const stopBtn = document.getElementById('stop-solution');
    const mainRunSolverBtn = document.getElementById('run-solver');

    if (stopBtn) stopBtn.style.display = 'inline-block';
    if (mainRunSolverBtn) mainRunSolverBtn.disabled = true;

    for (const char of solution) {
        if (executionStopped) {
            break;
        }
        switch (char) {
            case 'N': previewSlide('up'); break;
            case 'E': previewSlide('right'); break;
            case 'S': previewSlide('down'); break;
            case 'O': previewSlide('left'); break;
        }
        // Attendre que le mouvement de previewSlide soit terminé
        while (previewIsMoving) {
            await sleep(50); // Attendre 50ms avant de vérifier à nouveau
        }
        if (executionStopped) break; // Vérifier si l'arrêt a été demandé pendant le mouvement
        await sleep(200 / currentSpeed); // Délai entre les mouvements, ajustable par currentSpeed
    }

    if (stopBtn) stopBtn.style.display = 'none';
    if (mainRunSolverBtn) mainRunSolverBtn.disabled = false;
    executionStopped = false; 
}

    function sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    function isAnyDropdownOpen() {
        // Retourne true si un dropdown est ouvert sur la page
        return document.querySelector('.dropdown-open') !== null;
    }

    // Ajouter après la fonction initToolbar()

    // Amélioration du drag & drop pour mobile
    function initMobileInteractions() {
        // Ajout des interactions tactiles pour la toolbar
        document.querySelectorAll('#toolbar div').forEach(btn => {
            // Long press pour sélectionner un élément
            let touchTimer;
            let isTouching = false;
            let touchStartTime;
            
            btn.addEventListener('touchstart', function(e) {
                isTouching = true;
                touchStartTime = new Date().getTime();
                const type = btn.dataset.type;
                
                touchTimer = setTimeout(() => {
                    if (isTouching) {
                        // Sélectionner l'élément pour tous les types
                        selectedElement = selectedElement === type ? null : type;
                        document.querySelectorAll('#toolbar div').forEach(d => d.classList.remove('selected'));
                        if(selectedElement) {
                            btn.classList.add('selected');
                            if (type === 'player' || type === 'tp') {
                                alert(`${type === 'player' ? 'Player' : 'Portal'} selected. Tap any cell to place it.`);
                            }
                        }
                    }
                }, 500); // 500ms pour un appui long
                
                e.preventDefault(); // Empêcher le zoom ou autres actions par défaut
            }, { passive: false });
            
            btn.addEventListener('touchend', function(e) {
                const touchEndTime = new Date().getTime();
                const touchDuration = touchEndTime - touchStartTime;
                
                // Si le toucher était court (moins de 500ms), c'était un simple tap
                if (touchDuration < 500) {
                    const type = btn.dataset.type;
                    // Afficher une alerte explicative pour tous les types d'éléments
                    alert(`Long press on ${btn.textContent} to select it. Keep your finger pressed for about half a second.`);
                }
                
                clearTimeout(touchTimer);
                isTouching = false;
            });
            
            btn.addEventListener('touchcancel', function() {
                clearTimeout(touchTimer);
                isTouching = false;
            });
        });
        
        // Ajout de la gestion du "brush" tactile pour la grille
        const grid = document.getElementById('grid');
        let lastTouchedCell = null;
        
        // Ajouter un gestionnaire pour le toucher simple sur les cellules
        grid.addEventListener('touchend', function(e) {
            e.preventDefault();  // Ajouter ceci pour éviter les comportements indésirables
    
            if (isPreviewMode) return;
            
            // Si c'était un mouvement (brushing), ne pas traiter comme un tap
            if (lastTouchedCell !== null) {
                lastTouchedCell = null;
                return;
            }
            
            // Obtenir la cellule touchée
            const touch = e.changedTouches[0];
            const cell = document.elementFromPoint(touch.clientX, touch.clientY);
            
            if (cell && cell.classList.contains('cell')) {
                // console.log("Cell touched:", cell.dataset.row, cell.dataset.col);
                // console.log("Selected element:", selectedElement);
                
                if (selectedElement === 'player' || selectedElement === 'tp') {
                    // Placement de player ou tp
                    handleMobileSpecialElementPlacement(cell, selectedElement);
                    
                    // Désélectionner après placement
                    selectedElement = null;
                    document.querySelectorAll('#toolbar div').forEach(d => d.classList.remove('selected'));
                } else {
                    // Pour les autres éléments, utiliser handleCellInteraction normal
                    handleCellInteraction(cell);
                }
            }
        }, {passive: false});  // Assurez-vous que passive est false pour pouvoir utiliser preventDefault
        
        // Brushing (déplacement du doigt sur plusieurs cellules)
        grid.addEventListener('touchmove', function(e) {
            e.preventDefault();
            if (!selectedElement || isPreviewMode || selectedElement === 'player' || selectedElement === 'tp') return;
            
            const touch = e.touches[0];
            const cell = document.elementFromPoint(touch.clientX, touch.clientY);
            
            if (cell && cell.classList.contains('cell') && cell !== lastTouchedCell) {
                lastTouchedCell = cell;
                handleCellInteraction(cell);
            }
        }, { passive: false });
    }

    // Remplacer la fonction handleMobileSpecialElementPlacement par cette version simplifiée
function handleMobileSpecialElementPlacement(cell, elementType) {
    // console.log(`Placing ${elementType} on cell at row=${cell.dataset.row}, col=${cell.dataset.col}`);
    
    // Pour le joueur, supprimer l'ancien
    if (elementType === 'player') {
        // Supprime tout joueur existant
        const existingPlayer = document.querySelector('[data-element="player"]');
        if (existingPlayer && existingPlayer !== cell) {
            existingPlayer.innerHTML = '';
            existingPlayer.removeAttribute('data-element');
        }
    }
    
    // Pour les téléporteurs, vérifier qu'on n'en a pas plus de 2
    if (elementType === 'tp') {
        const tps = Array.from(document.querySelectorAll('[data-element="tp"]'));
        if (tps.length >= 2 && !tps.includes(cell)) {
            alert('Maximum 2 teleporters allowed');
            return;
        }
    }
    
    saveHistory();
    
    // Nettoyer la cellule cible
    cell.innerHTML = '';
    cell.classList.remove('wall', 'player', 'tp', 'path', 'hole');
    
    // Important: définir l'attribut data-element AVANT de créer les éléments visuels
    cell.setAttribute('data-element', elementType);
    
    // Créer l'élément visuel selon le type
    if (elementType === 'player') {
        const playerDiv = document.createElement('div');
        playerDiv.className = 'player';
        cell.appendChild(playerDiv);
        currentPlayerCell = cell;
        // console.log(`Player placed successfully at ${cell.dataset.row},${cell.dataset.col}`);
    } 
    else if (elementType === 'tp') {
        const tpDiv = document.createElement('div');
        tpDiv.className = 'tp';
        cell.appendChild(tpDiv);
        // console.log(`Teleporter placed successfully at ${cell.dataset.row},${cell.dataset.col}`);
    }
    else if (elementType === 'wall') {
        cell.classList.add('wall');
    }
    else if (elementType === 'path') {
        cell.classList.add('path');
    }
    else if (elementType === 'hole') {
        cell.classList.add('hole');
    }
}

// Ajouter cette fonction d'aide pour l'appeler juste avant de démarrer la prévisualisation
function forceDetectPlayer() {
    // Chercher par la classe visuelle plutôt que par le sélecteur :has
    const cells = document.querySelectorAll('.cell');
    for (let cell of cells) {
        const playerElement = cell.querySelector('.player');
        if (playerElement) {
            cell.setAttribute('data-element', 'player');
            currentPlayerCell = cell;
            // console.log("Player forcibly detected at:", cell.dataset.row, cell.dataset.col);
            return true;
        }
    }
    return false;
}

// Modifier le début de la fonction togglePreviewMode
togglePreviewMode = function() {
    if (!isPreviewMode) {
        // Vérifier et forcer la détection du joueur si nécessaire
        // if (!document.querySelector('[data-element="player"]') && forceDetectPlayer()) {
        //     console.log("Player was detected visually but not in data attributes, fixed.");
        // }
        
        // Maintenant essayer d'entrer en mode preview
        if (startPreviewMode()) {
            // Succès pour entrer en mode preview
            isPreviewMode = true;
            document.getElementById('toggle-preview').textContent = 'Exit preview';
            // Désélectionne la toolbar en mode preview
            selectedElement = null;
            document.querySelectorAll('#toolbar div').forEach(el => el.classList.remove('selected'));
        } else {
            // Échec pour entrer en mode preview (startPreviewMode a déjà affiché une alerte)
            // isPreviewMode reste false. Le texte du bouton doit rester 'Preview'.
            // Rien à faire de plus ici, car l'état n'a pas été changé en "preview actif".
        }
    } else { // Si on est déjà en mode preview, on essaie d'en sortir
        stopPreviewMode();
        isPreviewMode = false;
        document.getElementById('toggle-preview').textContent = 'Preview';
    }
};
    </script>

</body>
</html>