<?php
/**
 * Snippet ID: 3422
 * Title: Color Titulos Popup Foodbook
 * Status: publish
 * Exported from WPCode
 */

document.addEventListener('DOMContentLoaded', function() {\n    const infoItems = document.querySelectorAll('.modal-order-top-info h4.order-id');\n    \n    infoItems.forEach(item => {\n        const fullText = item.innerHTML;\n        const colonIndex = fullText.indexOf(':');\n        \n        if(colonIndex !== -1) {\n            const beforeColon = fullText.substring(0, colonIndex + 1);\n            const afterColon = fullText.substring(colonIndex + 1);\n            \n            item.innerHTML = `${beforeColon}<span class="value-part">${afterColon}</span>`;\n        }\n    });\n});
