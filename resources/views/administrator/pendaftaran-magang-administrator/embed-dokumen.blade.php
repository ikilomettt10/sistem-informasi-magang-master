<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preview Dokumen</title>
    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            background: #fff;
            overflow: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        html::-webkit-scrollbar,
        body::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }

        .pdf-embed {
            display: block;
            width: 100%;
            min-height: 100%;
            height: 100vh;
            border: 0;
            background: #fff;
        }
    </style>
</head>
<body>
    <embed src="{{ $fileUrl }}#toolbar=0&navpanes=0&scrollbar=0&statusbar=0&messages=0&view=FitH"
        type="application/pdf" class="pdf-embed">
</body>
</html>
