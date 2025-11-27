(function() {
    const authHash = window.__WIDGET_AUTH_HASH;

    if (!authHash) {
        console.error('Widget Main: Auth Hash não encontrado. O loader falhou ou não executou.');
        return;
    }

    const API_BASE_URL = 'http://localhost:8000/api'; 
    const configUrl = `${API_BASE_URL}/v1/widget/config?auth_hash=${authHash}`;

    fetch(configUrl)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Configuração falhou com status: ${response.status}`);
            }
            return response.json();
        })
        .then(config => {
            console.log('Widget Main: Configuração JSON recebida:', config);
            
            renderWidget(config);
        })
        .catch(error => {
            console.error('Widget Main: Erro ao buscar configuração:', error.message);
        });

    function renderWidget(config) {
        const container = document.createElement('div');
        container.id = 'widget-container';
        container.style.cssText = `
            position: fixed; 
            bottom: 20px; 
            right: 20px; 
            width: 300px; 
            padding: 15px;
            background: ${config.settings.color || '#F3F4F6'}; /* Usa cor do JSON */
            border-radius: 8px; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            font-family: Arial, sans-serif;
            z-index: 9999;
        `;

        const initialStepId = config.initial_step;
        const stepConfig = config.steps[initialStepId];

        if (!stepConfig || stepConfig.type !== 'uiForm') {
             container.innerHTML = `<div>Erro: Configuração inicial inválida.</div>`;
             document.body.appendChild(container);
             return;
        }

        container.innerHTML = `<h2>${stepConfig.title || 'Formulário do Widget'}</h2>`;

        stepConfig.elements.forEach(element => {
            let elementHtml = '';
            
            if (element.type === 'email' || element.type === 'text') {
                elementHtml = `
                    <label style="display: block; margin-top: 10px; font-weight: bold;">${element.label || 'Campo'}:</label>
                    <input type="${element.type}" id="${element.id}" placeholder="${element.placeholder || 'Preencha aqui...'}" style="width: 95%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
                `;
            } else if (element.type === 'button') {
                elementHtml = `
                    <button 
                        id="submit-btn" 
                        data-action="${element.action}"
                        style="background-color: ${config.settings.color || '#3B82F6'}; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; margin-top: 15px;"
                    >
                        ${element.label || 'Enviar'}
                    </button>
                `;
            }
            container.innerHTML += elementHtml;
        });

        document.body.appendChild(container);

        const submitButton = document.getElementById('submit-btn');
        if (submitButton) {
            submitButton.addEventListener('click', handleSubmit);
        }
    }

    function handleSubmit() {
        alert('Submissão iniciada!');
    }

})();