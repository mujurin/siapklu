function tambahInput() {
    var containerDeskripsi = document.getElementById("containerDeskripsi");
    var card1=document.createElement("div");
    card1.classList.add("card","p-3");
    var div1=document.createElement("div");
      div1.classList.add("row","mb-2");
      var label1=document.createElement("label");
          label1.classList.add("col-sm-2","col-form-label");
          label1.textContent="keterangan";
      var div2=document.createElement("div");
          div2.classList.add("col-sm-10","mb-2");
      var input1=document.createElement("input");
          input1.classList.add("form-control");
          input1.type = "text";
          // input1.name = "keterangan[]" + (containerDeskripsi.children.length + 1);
          input1.name = "keterangan[]" ;
    
      var label2=document.createElement("label");
          label2.classList.add("col-sm-2","col-form-label");
          label2.textContent="nilai";
      var div3=document.createElement("div");
          div3.classList.add("col-sm-10");
      var input2=document.createElement("input");
          input2.classList.add("form-control");
          input2.type = "text";
          // input2.name = "nilai[]" + (containerDeskripsi.children.length + 1);
          input2.name = "nilai[]";

      var msauto=document.createElement("div");
          msauto.classList.add("ms-auto");
      var btngroup=document.createElement("div");
          btngroup.classList.add("btn-group");
      var a1=document.createElement("a");
          a1.classList.add("btn","btn-sm","btn-danger");
          a1.textContent="Hapus";
          a1.onclick= function() {hapusInput(this);};
    
  btngroup.appendChild(a1);
  msauto.appendChild(btngroup);

    div3.appendChild(input2);
    div2.appendChild(input1);

    div1.appendChild(label1);
    div1.appendChild(div2);
    div1.appendChild(label2);
    div1.appendChild(div3);
    card1.appendChild(div1);
    card1.appendChild(msauto);
    containerDeskripsi.appendChild(card1);
  }
  
  function hapusInput(tombol) {
    const cardRemove=tombol.parentNode.parentNode.parentNode;
    cardRemove.remove();}

  
    function previewImage(input) {
  if (input.files && input.files[0]) {
      var reader = new FileReader();

      reader.onload = function(e) {
          $('#image-preview img').attr('src', e.target.result);
          $('#image-preview img').css('display', 'block');
      }

      reader.readAsDataURL(input.files[0]);
  } else {
      $('#image-preview img').attr('src', '#');
      $('#image-preview img').css('display', 'none');
  }
}

$('#myModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var url = button.data('url'); 
    const form = $(this).find('form');
    form.attr('action', url);
  });