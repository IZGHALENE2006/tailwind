$(document).ready(function(){
    $("#addmada").click(function(){
    $("#content").hide()
    $("#navaction").hide()
    $(".fromadd").show()
    $(".container").addClass("containerclick")
   })
$("#button").click(function(e){
    e.preventDefault();

    let nom = $("#namemada").val();
    let color = $('input[name="color"]:checked').val();

    $.ajax({
        url: "/add_mada.php",
        method: "POST",
        data: {
            nom: nom,
            color: color
        },
        success: function(response){
            // ✅ بعد التخزين فـ DB، نقدر نضيف الكارت و نرجع الواجهة
            // (ممكن نزيد ID من DB إلى بغيت)
            let mydiv = $("<div></div>").addClass("carde").css("background-color", color);
            let h1 = $("<h1></h1>").text(nom);
            let info = $("<div></div>").addClass("info");
            let in1 = $("<div></div>").addClass("in tamarin");
            let in2 = $("<div></div>").addClass("in hadf");
            info.append(in1, in2);
            mydiv.append(h1, info);
            $(".cards").append(mydiv);

            $(".container").removeClass("containerclick");
            $(".fromadd").hide();
            $("#content").show();
            $("#navaction").show();
        }
    });
});


})

  
