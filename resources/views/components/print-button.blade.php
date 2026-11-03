<button id="printButton" class="btn btn-outline-primary">
    <i class="fas fa-print me-2"></i> Print
</button>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const printBtn = document.getElementById('printButton');

    if (printBtn) {
        printBtn.addEventListener('click', function () {
            const card = document.querySelector('.card');
            if (!card) {
                alert('No content found to print!');
                return;
            }

            // Clone content to avoid altering the live DOM
            const clone = card.cloneNode(true);

            // Remove buttons (including edit/back/print)
            clone.querySelectorAll('button, a.btn').forEach(btn => btn.remove());

            // Fix image paths — convert relative URLs to absolute URLs
            const baseUrl = window.location.origin;
            clone.querySelectorAll('img').forEach(img => {
                if (img.src.startsWith('/')) {
                    img.src = baseUrl + img.src;
                } else if (!img.src.startsWith('http')) {
                    img.src = baseUrl + '/' + img.src;
                }
            });

            // Open a new print window
            const printWindow = window.open('', '', 'width=900,height=700');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Print - Talents Meet 2025</title>
                        <style>
                            body {
                                font-family: Arial, sans-serif;
                                margin: 40px;
                            }
                            h1 {
                                text-align: center;
                                color: #007bff;
                                margin-bottom: 20px;
                            }
                            img {
                                display: block;
                                margin: 10px auto;
                                max-width: 100%;
                                border-radius: 8px;
                                box-shadow: 0 0 6px rgba(0,0,0,0.1);
                            }
                            table, p, ul, li {
                                font-size: 14px;
                                color: #000;
                            }
                            hr {
                                margin: 20px 0;
                                border: none;
                                border-top: 1px solid #ccc;
                            }
                            .footer {
                                text-align: center;
                                margin-top: 40px;
                                font-size: 12px;
                                color: #777;
                            }
                        </style>
                    </head>
                    <body>
                        <h1>Talents Meet 2025 - Event Details</h1>
                        ${clone.innerHTML}
                        
                    </body>
                </html>
            `);

            printWindow.document.close();

            // Wait a short moment for images to load before printing
            setTimeout(() => {
                printWindow.focus();
                printWindow.print();
            }, 500);
        });
    }
});
</script>
@endpush
