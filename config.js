local = false;
hostname = window.location.hostname;
protocal = document.location.protocol;
var d_i = "";
d_i = protocal+'//'+hostname;
baseurl = d_i+'/'; //base uri, global
socket = false;
//socket = io.connect(d_i+':3000');
console.log(baseurl);