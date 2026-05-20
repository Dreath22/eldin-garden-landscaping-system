// 1. The Extended Styling Map
const stylingMap = {
    base: {
        outer: {
            position: 'fixed',
            top: '20px',
            left: '50%',
            transform: 'translateX(-50%)',
            width: '90%',
            maxWidth: '500px',
            color: '#333333',
            justifyContent: 'center',
            display: 'flex',
            zIndex: '9999',
            transition: 'all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275)', // smooth bounce effect
            opacity: '0'
        },
        inner: {
            display: 'flex',
            justifyContent: 'space-between',
            padding: '16px 20px',
            alignItems: 'center',
            borderRadius: '12px',
            width: '100%',
            boxShadow: '0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1)',
            fontFamily: 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
            fontSize: '14px',
            fontWeight: '500'
        }
    },
    // Expanded Types
    types: {
        info: {
            inner: { borderLeft: '5px solid #2196F3', backgroundColor: '#E3F2FD', color: '#0D47A1' },
            icon: 'ℹ️'
        },
        success: {
            inner: { borderLeft: '5px solid #4CAF50', backgroundColor: '#E8F5E9', color: '#1B5E20' },
            icon: '✅'
        },
        error: {
            inner: { borderLeft: '5px solid #F44336', backgroundColor: '#FFEBEE', color: '#B71C1C' },
            icon: '❌'
        },
        warning: {
            inner: { borderLeft: '5px solid #FF9800', backgroundColor: '#FFF3E0', color: '#E65100' },
            icon: '⚠️'
        },
        loading: {
            inner: { borderLeft: '5px solid #9C27B0', backgroundColor: '#F3E5F5', color: '#4A148C' },
            icon: '⏳'
        },
        dark: {
            inner: { borderLeft: '5px solid #FFFFFF', backgroundColor: '#212121', color: '#FFFFFF' },
            icon: '🌙'
        }
    }
};

// Helper function to dynamically merge and apply styles
function applyStyles(element, ...styleObjects) {
    styleObjects.forEach(styleObject => {
        if (!styleObject) return;
        Object.keys(styleObject).forEach(key => {
            element.style[key] = styleObject[key];
        });
    });
}

/**
 * Shows a customizable, timed modal notification.
 * @param {Object} options
 * @param {string} options.type - 'info', 'success', 'error', 'warning', 'loading', 'dark'
 * @param {string} options.message - Text to display inside the modal
 * @param {number} options.duration - Time in ms before auto-removal
 * @param {Object} options.customStyles - Style overrides for { outer: {}, inner: {} }
 */
export function showModal({ 
    type = 'info', 
    message = 'Notification', 
    duration = 3500, 
    customStyles = {} 
}) {
    // 2. Element Creation & Structure
    const outerDiv = document.createElement('div');
    const innerDiv = document.createElement('div');
    const contentWrapper = document.createElement('div');
    const iconSpan = document.createElement('span');
    const textSpan = document.createElement('span');

    iconSpan.textContent = stylingMap.types[type]?.icon || '🔔';
    textSpan.textContent = message;
    
    contentWrapper.style.display = 'flex';
    contentWrapper.style.alignItems = 'center';
    contentWrapper.style.gap = '12px';
    contentWrapper.appendChild(iconSpan);
    contentWrapper.appendChild(textSpan);
    
    innerDiv.appendChild(contentWrapper);
    outerDiv.appendChild(innerDiv);
    document.body.appendChild(outerDiv);

    // 3. Layering Styles (Base -> Theme Type -> Direct Custom Customizations)
    applyStyles(outerDiv, stylingMap.base.outer, customStyles.outer);
    applyStyles(innerDiv, stylingMap.base.inner, stylingMap.types[type]?.inner, customStyles.inner);

    // 4. Trigger Intro Animation
    setTimeout(() => {
        outerDiv.style.opacity = '1';
        outerDiv.style.transform = 'translateX(-50%) translateY(15px)';
    }, 10);

    // 5. Setup Outro and Destruction Timers
    setTimeout(() => {
        outerDiv.style.opacity = '0';
        outerDiv.style.transform = 'translateX(-50%) translateY(0px)';
        
        setTimeout(() => {
            outerDiv.remove();
        }, 300);
    }, duration);
}