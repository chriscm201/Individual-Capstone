function checkDiscount() {
    const now = new Date();
    const minute = now.getMinutes();
    if (minute % 2 == 1) {
        alert("Enjoy 10 percent off your order!");
    }
    else {
        alert("There are no discounts available, please wait a minute.");
    }
}