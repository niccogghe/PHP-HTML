{\rtf1\ansi\ansicpg1252\cocoartf2759
\cocoatextscaling0\cocoaplatform0{\fonttbl\f0\fswiss\fcharset0 Helvetica;}
{\colortbl;\red255\green255\blue255;}
{\*\expandedcolortbl;;}
\paperw11900\paperh16840\margl1440\margr1440\vieww11520\viewh8400\viewkind0
\pard\tx720\tx1440\tx2160\tx2880\tx3600\tx4320\tx5040\tx5760\tx6480\tx7200\tx7920\tx8640\pardirnatural\partightenfactor0

\f0\fs24 \cf0 <!DOCTYPE html>\
<html>\
<head>\
    <meta charset="UTF-8">\
    <title>Triangolo Generato</title>\
</head>\
<body>\
    <?php\
    if (isset($_GET['n']) && is_numeric($_GET['n'])) \{\
        $n = intval($_GET['n']);\
\
        echo "<h2>Triangolo con il numero $n</h2>";\
        echo "<pre>";\
        for ($i = 1; $i <= $n; $i++) \{\
            echo str_repeat($n, $i) . "\\n";\
        \}\
        echo "</pre>";\
    \} else \{\
        echo "<p>Valore non valido. Torna indietro e inserisci un numero.</p>";\
    \}\
    ?>\
\
    <p><a href="index.html">Torna indietro</a></p>\
</body>\
</html>\
}