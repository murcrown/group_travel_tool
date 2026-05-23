
    /*Con esta expresión regular solamente admitiremos valores numéricos, 
    Esto lo puedo usar para validar campos númericos como el id del usuario*/
    const idRegex = /^[0-9]+$/; 
    /* Valor que permite identificar patrones propios de un mail tales como, letras, puntos y barras bajas,
    seguido de la existencia de @, nuevamente letras, seguido de "."" y un total de letras que puede oscilar entre 2 y 4 */
    const emailRegex = /[\w._%+-]+@[\w.-]+\.[a-zA-Z]{2,4}/; 

