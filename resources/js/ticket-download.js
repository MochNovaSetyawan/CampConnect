const COLORS = {
    paper: '#f5f7f3',
    ink: '#10231f',
    teal: '#0c625b',
    tealDark: '#103a35',
    tealLight: '#d9f4e8',
    tealBright: '#14b8a6',
    white: '#ffffff',
    slate: '#64748b',
    slateLight: '#e2e8f0',
    coral: '#f97362',
    sun: '#f4c95d',
};

const roundedPath = (context, x, y, width, height, radius) => {
    const safeRadius = Math.min(radius, width / 2, height / 2);

    context.beginPath();
    context.moveTo(x + safeRadius, y);
    context.arcTo(x + width, y, x + width, y + height, safeRadius);
    context.arcTo(x + width, y + height, x, y + height, safeRadius);
    context.arcTo(x, y + height, x, y, safeRadius);
    context.arcTo(x, y, x + width, y, safeRadius);
    context.closePath();
};

const fillRoundedRect = (context, x, y, width, height, radius, color) => {
    roundedPath(context, x, y, width, height, radius);
    context.fillStyle = color;
    context.fill();
};

const strokeRoundedRect = (context, x, y, width, height, radius, color, lineWidth = 2) => {
    roundedPath(context, x, y, width, height, radius);
    context.strokeStyle = color;
    context.lineWidth = lineWidth;
    context.stroke();
};

const getWrappedLines = (context, text, maxWidth) => {
    const words = String(text).trim().split(/\s+/);
    const lines = [];
    let currentLine = '';

    words.forEach((word) => {
        const candidate = currentLine ? `${currentLine} ${word}` : word;

        if (context.measureText(candidate).width <= maxWidth || !currentLine) {
            currentLine = candidate;
            return;
        }

        lines.push(currentLine);
        currentLine = word;
    });

    if (currentLine) {
        lines.push(currentLine);
    }

    return lines;
};

const drawWrappedText = (context, text, x, y, maxWidth, lineHeight, maxLines = 3) => {
    const lines = getWrappedLines(context, text, maxWidth);
    const visibleLines = lines.slice(0, maxLines);

    if (lines.length > maxLines) {
        let finalLine = visibleLines[maxLines - 1];

        while (context.measureText(`${finalLine}…`).width > maxWidth && finalLine.length > 1) {
            finalLine = finalLine.slice(0, -1);
        }

        visibleLines[maxLines - 1] = `${finalLine.trim()}…`;
    }

    visibleLines.forEach((line, index) => {
        context.fillText(line, x, y + (index * lineHeight));
    });

    return y + (visibleLines.length * lineHeight);
};

const drawLabel = (context, label, x, y) => {
    context.fillStyle = COLORS.slate;
    context.font = '700 22px "Instrument Sans", Arial, sans-serif';
    context.fillText(label.toUpperCase(), x, y);
};

const drawTicket = (data) => {
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d');

    canvas.width = 1200;
    canvas.height = 1600;

    context.fillStyle = COLORS.paper;
    context.fillRect(0, 0, canvas.width, canvas.height);

    context.fillStyle = `${COLORS.tealBright}24`;
    context.beginPath();
    context.arc(1080, 160, 230, 0, Math.PI * 2);
    context.fill();

    context.fillStyle = `${COLORS.sun}45`;
    context.beginPath();
    context.arc(80, 1460, 250, 0, Math.PI * 2);
    context.fill();

    fillRoundedRect(context, 64, 64, 1072, 476, 54, COLORS.tealDark);

    fillRoundedRect(context, 116, 112, 64, 64, 22, COLORS.white);
    context.strokeStyle = COLORS.teal;
    context.lineWidth = 5;
    context.beginPath();
    context.moveTo(136, 135);
    context.lineTo(159, 126);
    context.lineTo(162, 158);
    context.stroke();

    context.fillStyle = COLORS.teal;
    [ [136, 135], [159, 126], [162, 158] ].forEach(([x, y]) => {
        context.beginPath();
        context.arc(x, y, 7, 0, Math.PI * 2);
        context.fill();
    });

    context.fillStyle = COLORS.white;
    context.font = '700 33px "Instrument Sans", Arial, sans-serif';
    context.fillText('CampConnect', 200, 143);
    context.fillStyle = '#99f6e4';
    context.font = '700 17px "Instrument Sans", Arial, sans-serif';
    context.fillText('KAMPUS TICKET', 202, 170);

    fillRoundedRect(context, 790, 112, 294, 66, 33, COLORS.tealLight);
    context.fillStyle = COLORS.tealBright;
    context.beginPath();
    context.arc(830, 145, 9, 0, Math.PI * 2);
    context.fill();
    context.fillStyle = COLORS.teal;
    context.font = '700 19px "Instrument Sans", Arial, sans-serif';
    context.fillText('TERKONFIRMASI', 854, 152);

    context.fillStyle = '#99f6e4';
    context.font = '700 20px "Instrument Sans", Arial, sans-serif';
    context.fillText('TIKET PESERTA', 116, 264);

    context.fillStyle = COLORS.white;
    context.font = '700 52px "Instrument Sans", Arial, sans-serif';
    drawWrappedText(context, data.event, 116, 330, 880, 62, 2);

    fillRoundedRect(context, 64, 480, 1072, 1048, 54, COLORS.white);

    context.fillStyle = COLORS.coral;
    context.beginPath();
    context.arc(64, 632, 24, 0, Math.PI * 2);
    context.fill();
    context.fillStyle = COLORS.paper;
    context.beginPath();
    context.arc(64, 632, 12, 0, Math.PI * 2);
    context.fill();

    context.fillStyle = COLORS.sun;
    context.beginPath();
    context.arc(1136, 632, 24, 0, Math.PI * 2);
    context.fill();
    context.fillStyle = COLORS.paper;
    context.beginPath();
    context.arc(1136, 632, 12, 0, Math.PI * 2);
    context.fill();

    drawLabel(context, 'Nama peserta', 116, 586);
    context.fillStyle = COLORS.ink;
    context.font = '700 46px "Instrument Sans", Arial, sans-serif';
    const nameEnd = drawWrappedText(context, data.name, 116, 642, 860, 54, 2);

    context.fillStyle = COLORS.slate;
    context.font = '500 24px "Instrument Sans", Arial, sans-serif';
    context.fillText(data.institution, 116, nameEnd + 10);

    context.setLineDash([14, 14]);
    context.strokeStyle = COLORS.slateLight;
    context.lineWidth = 3;
    context.beginPath();
    context.moveTo(116, 790);
    context.lineTo(1084, 790);
    context.stroke();
    context.setLineDash([]);

    drawLabel(context, 'Kode pendaftaran', 116, 856);
    fillRoundedRect(context, 116, 888, 968, 160, 28, '#f0fdfa');
    strokeRoundedRect(context, 116, 888, 968, 160, 28, '#99f6e4', 3);
    context.fillStyle = COLORS.teal;
    context.font = '700 64px "Instrument Sans", Arial, sans-serif';
    context.textAlign = 'center';
    context.fillText(data.code, 600, 990);
    context.textAlign = 'left';

    drawLabel(context, 'Tanggal & waktu', 116, 1122);
    context.fillStyle = COLORS.ink;
    context.font = '700 29px "Instrument Sans", Arial, sans-serif';
    context.fillText(`${data.date} · ${data.time} WIB`, 116, 1168);

    drawLabel(context, 'Lokasi', 620, 1122);
    context.fillStyle = COLORS.ink;
    context.font = '700 29px "Instrument Sans", Arial, sans-serif';
    drawWrappedText(context, data.location, 620, 1168, 450, 36, 2);

    fillRoundedRect(context, 116, 1260, 968, 126, 28, '#ecfdf5');
    fillRoundedRect(context, 148, 1294, 58, 58, 29, COLORS.teal);
    context.strokeStyle = COLORS.white;
    context.lineWidth = 7;
    context.lineCap = 'round';
    context.beginPath();
    context.moveTo(164, 1323);
    context.lineTo(174, 1333);
    context.lineTo(192, 1311);
    context.stroke();

    context.fillStyle = COLORS.teal;
    context.font = '700 27px "Instrument Sans", Arial, sans-serif';
    context.fillText('Kursi peserta sudah dikonfirmasi', 234, 1314);
    context.fillStyle = '#047857';
    context.font = '500 21px "Instrument Sans", Arial, sans-serif';
    context.fillText('Tunjukkan tiket ini kepada panitia saat registrasi ulang.', 234, 1348);

    context.fillStyle = COLORS.slate;
    context.font = '500 19px "Instrument Sans", Arial, sans-serif';
    context.fillText(`Diunduh pada ${data.downloadedAt}`, 116, 1455);
    context.textAlign = 'right';
    context.font = '700 19px "Instrument Sans", Arial, sans-serif';
    context.fillText('CampConnect · ruang untuk bertumbuh', 1084, 1455);
    context.textAlign = 'left';

    return canvas;
};

const downloadCanvas = (canvas, filename) => {
    canvas.toBlob((blob) => {
        if (!blob) {
            return;
        }

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        link.remove();
        window.setTimeout(() => URL.revokeObjectURL(url), 1000);
    }, 'image/png');
};

const initializeTicketDownload = () => {
    const button = document.querySelector('[data-ticket-download]');

    if (!button) {
        return;
    }

    button.addEventListener('click', async () => {
        const label = button.querySelector('[data-ticket-label]');
        const originalLabel = label?.textContent;

        button.disabled = true;

        if (label) {
            label.textContent = 'Menyiapkan tiket...';
        }

        try {
            await document.fonts?.ready;

            const downloadedAt = new Intl.DateTimeFormat('id-ID', {
                dateStyle: 'long',
                timeStyle: 'short',
            }).format(new Date());

            const canvas = drawTicket({
                code: button.dataset.code,
                name: button.dataset.name,
                institution: button.dataset.institution,
                event: button.dataset.event,
                date: button.dataset.date,
                time: button.dataset.time,
                location: button.dataset.location,
                downloadedAt,
            });

            downloadCanvas(canvas, `tiket-${button.dataset.code}.png`);
        } finally {
            button.disabled = false;

            if (label) {
                label.textContent = originalLabel;
            }
        }
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeTicketDownload);
} else {
    initializeTicketDownload();
}
