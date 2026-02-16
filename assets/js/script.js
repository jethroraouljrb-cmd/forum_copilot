// assets/js/script.js
function confirmDelete(url) {
    if (confirm('Are you sure you want to delete this?')) {
        window.location.href = url;
    }
}

// dynamic registration selects
document.addEventListener('DOMContentLoaded', function() {
    var fac = document.getElementById('faculte');
    var dept = document.getElementById('departement');
    if(fac && dept) {
        fac.addEventListener('change', function() {
            var fid = this.value;
            dept.innerHTML = '<option>Chargement...</option>';
            fetch('/forum_copilot/get_departements.php?faculte_id=' + fid)
                .then(function(resp){ return resp.json(); })
                .then(function(data){
                    dept.innerHTML = '';
                    data.forEach(function(d){
                        var o = document.createElement('option');
                        o.value = d.id;
                        o.textContent = d.nom_departement;
                        dept.appendChild(o);
                    });
                })
                .catch(function(){ dept.innerHTML = '<option>Erreur</option>'; });
        });
    }
});
