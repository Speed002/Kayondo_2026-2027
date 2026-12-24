{{--
    Shared look for every downloadable document (agreements and forms).
    Fonts: PT Serif for the body text (easy to read in print) and PT Sans for
    headings and labels. Both are bundled in public/fonts so DomPDF does not
    need internet access. Only styling lives here; the wording of each document
    stays in its own template.
--}}
<style>
    @font-face { font-family: 'PT Serif'; font-style: normal; font-weight: normal; src: url('{{ public_path('fonts/PTSerif-Regular.ttf') }}') format('truetype'); }
    @font-face { font-family: 'PT Serif'; font-style: normal; font-weight: bold;   src: url('{{ public_path('fonts/PTSerif-Bold.ttf') }}') format('truetype'); }
    @font-face { font-family: 'PT Serif'; font-style: italic; font-weight: normal; src: url('{{ public_path('fonts/PTSerif-Italic.ttf') }}') format('truetype'); }
    @font-face { font-family: 'PT Serif'; font-style: italic; font-weight: bold;   src: url('{{ public_path('fonts/PTSerif-BoldItalic.ttf') }}') format('truetype'); }
    @font-face { font-family: 'PT Sans';  font-style: normal; font-weight: normal; src: url('{{ public_path('fonts/PTSans-Regular.ttf') }}') format('truetype'); }
    @font-face { font-family: 'PT Sans';  font-style: normal; font-weight: bold;   src: url('{{ public_path('fonts/PTSans-Bold.ttf') }}') format('truetype'); }

    /* Page box: leaves room for the decorative border on every page */
    @page { margin: 12mm 12mm 12mm 12mm; }

    html, body {
        font-family: 'PT Serif', 'DejaVu Serif', serif !important;
        color: #1f2933;
    }
    body { margin: 0; padding: 0; }

    /* Headings, labels and table headers in the sans companion font */
    h1, h2, h3, h4, h5, h6, th, strong, b, .bg-blue, .blue-color, .red-color {
        font-family: 'PT Sans', 'DejaVu Sans', sans-serif !important;
    }

    /* Brand accents taken from the system theme (navy + sky) */
    .blue-color { color: #1f6fa8 !important; }
    .red-color  { color: #c0392b !important; }
    .bg-blue    { background-color: #254660 !important; color: #ffffff !important; }

    /* Each logical page of the agreements starts on a fresh sheet */
    #second-page, .third-page, .fourth-page, .fifth-page, .sixth-page,
    .seventh-page, .eighth-page, .nineth-page { page-break-before: always; }

    /* Slightly tighter text so each section still fits on one sheet */
    p, li, td, th, span { line-height: 1.2; }
    p { font-size: 12px !important; }
    #second-page ul li p, #second-page div p { font-size: 14.5px !important; }

    @if (!empty($agreement))
    /* PT fonts are a little larger than the old default font, so the agreement
       text is set at 13px to keep every section on its own single sheet. */
    body, p, li, td, th { font-size: 13px !important; }
    #second-page ul li p, #second-page div p { font-size: 14.5px !important; }
    @endif

    table { border-collapse: collapse; }
    .bordered-table th, .bordered-table td { border-color: #b7c9d9 !important; padding: 6px 14px !important; }
    .bordered-table th { background-color: #254660; color: #ffffff; letter-spacing: 0.3px; }
    .bordered-table tr:nth-child(even) td { background-color: #f3f7fb; }
    hr { border: 0; border-top: 1px solid #9fb3c8; }

    /* Decorative frame drawn on every page (fixed elements repeat per page in DomPDF) */
    .doc-frame {
        position: fixed;
        top: -8mm; bottom: -8mm; left: -8mm; right: -8mm;
        border: 3px double #254660;
        border-radius: 4px;
    }
    .doc-frame-inner {
        position: fixed;
        top: -6.6mm; bottom: -6.6mm; left: -6.6mm; right: -6.6mm;
        border: 0.6px solid #7fb3d5;
    }
</style>
