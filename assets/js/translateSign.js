window.translateSign = function(sign) {
    const signs = {
        "Capricórnio": "capricorn",
        "Aquário": "aquarius",
        "Peixes": "pisces",
        "Áries": "aries",
        "Touro": "taurus",
        "Gêmeos": "gemini",
        "Câncer": "cancer",
        "Leão": "leo",
        "Virgem": "virgo",
        "Libra": "libra",
        "Escorpião": "scorpio",
        "Sagitário": "sagittarius"
    };
    return signs[sign] || sign;
};