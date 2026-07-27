document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('terminalBody');
    if (!el) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const lines = JSON.parse(el.dataset.lines || '[]');

    if (prefersReducedMotion) {
        el.textContent = lines.join('\n');
        return;
    }

    let output = '';
    let lineIndex = 0;
    let charIndex = 0;

    function typeNext() {
        if (lineIndex >= lines.length) {
            el.innerHTML = output + '<span class="cursor"></span>';
            return;
        }

        const currentLine = lines[lineIndex];

        if (charIndex < currentLine.length) {
            output += currentLine[charIndex];
            charIndex++;
            el.innerHTML = output + '<span class="cursor"></span>';
            setTimeout(typeNext, currentLine.startsWith('$') ? 35 : 12);
        } else {
            output += '\n';
            lineIndex++;
            charIndex = 0;
            setTimeout(typeNext, 180);
        }
    }

    typeNext();
});
