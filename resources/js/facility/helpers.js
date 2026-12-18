export function isValidCoordinate(lat, lng) {

    return (

        !isNaN(lat) &&
        !isNaN(lng) &&
        lat >= 4 &&
        lat <= 5 &&
        lng >= 100 &&
        lng <= 102

    );

}