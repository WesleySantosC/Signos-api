<?php

    function generateXml($signName, $date, $period, $horoscope) {
        $xml  = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<signos>\n";
        $xml .= "    <sign>" . htmlspecialchars($signName) . "</sign>\n";
        $xml .= "    <date>" . htmlspecialchars($date) . "</date>\n";
        $xml .= "    <prediction>" . htmlspecialchars($horoscope) . "</prediction>\n";
        $xml .= "</signos>\n";

        return $xml;
    }

?>