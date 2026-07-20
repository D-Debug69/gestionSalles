<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin - Toutes les Reservations</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body { padding-top: 70px; }
    .top-brand { font-weight:700; letter-spacing: .5px; }
    .card-overview { min-height: 120px; }
    :root { --sidebar-width: 240px; }

    .page-hero {
  height: 220px;
  background-image:
    linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.05)),
    url('{{ asset("images/cbc.jpeg") }}');
  background-size: cover;
  background-position: center;
  display: flex;
  align-items: flex-end;
  color: #fff;
  padding: 1rem;
  margin-top: -100px;
}

.sidebar {
  position: fixed;
  top: 0;
  left: 0;
  bottom: 0;
  width: var(--sidebar-width);
  background:#fff;
  border-right:1px solid #e6e6e6;
  z-index:1030;
  overflow:auto;
  transform: translateX(0);
  transition: transform .25s ease, width .25s ease;
}

/* Etat masqué */
.sidebar.collapsed {
  transform: translateX(calc(-1 * var(--sidebar-width)));
}

.sidebar .logo {
  width: 70px;
  height: 70px;
  object-fit: cover;
  display: block;
}

/* Content se décale */
.content {
  margin-left: var(--sidebar-width);
  width: calc(100% - var(--sidebar-width));
  min-height: 100vh;
  padding: 1.25rem;
  transition: margin-left .25s ease, width .25s ease;
}
.content.collapsed {
  margin-left: 0;
  width: 100%;
}

/* bouton toggle (fixe en haut gauche) */
.sidebar-toggle { position: fixed; top: .75rem; left: .75rem; z-index:1040; }

/* Mobile behavior: translate default to hidden and show via .show */
@media (max-width: 991.98px) {
  .sidebar { transform: translateX(-100%); }
  .sidebar.show { transform: translateX(0); }
  .content { margin-left: 0; }
}
    </style>
</head>
<body>
    @include('partials.sidebar')

<button id="sidebarToggle" class="btn btn-sm btn-outline-secondary sidebar-toggle" aria-controls="mainSidebar" aria-expanded="true">☰</button>

@include('partials.header', ['title' => 'CBC-Gestion Reservations'])

<main class="content">

  <div class="container py-3">
    <form method="GET" action="{{ route('allReservationsView') }}" class="mb-3">
  <div class="input-group">
    <input
      type="search"
      name="search"
      class="form-control"
      placeholder="Rechercher par salle, demandeur, email, téléphone..."
      value="{{ request('search') }}"
      aria-label="Recherche réservation"
    />
    @if(request('filter'))
      <input type="hidden" name="filter" value="{{ request('filter') }}">
    @endif
    @if(request('archived') === '1')
      <input type="hidden" name="archived" value="1">
    @endif
    <button class="btn btn-primary" type="submit">Rechercher</button>
  </div>
</form>
  </div>


  <!-- le contenu existant de la page -->
<div class="d-flex justify-content-end gap-2 mb-4 flex-wrap">
  <a href="{{ route('allReservationsView') }}" class="btn {{ request('filter') ? 'btn-outline-primary' : 'btn-primary' }}">
    Toutes
  </a>
  <a href="{{ route('allReservationsView', ['filter' => 'en attente']) }}" class="btn {{ request('filter') === 'en attente' ? 'btn-warning' : 'btn-outline-warning' }}">
    En attente
  </a>
  <a href="{{ route('allReservationsView', ['filter' => 'confirmé']) }}" class="btn {{ request('filter') === 'confirmé' ? 'btn-success' : 'btn-outline-success' }}">
    Acceptées
  </a>
  <a href="{{ route('allReservationsView', ['filter' => 'refusé']) }}" class="btn {{ request('filter') === 'refusé' ? 'btn-danger' : 'btn-outline-danger' }}">
    Rejetées
  </a>
  <a href="{{ route('allReservationsView', ['archived' => 1]) }}" class="btn btn-outline-secondary">
    Archivées
  </a>
</div>

@if ($reservations->isEmpty())

<div class="alert alert-info">
  <p>Aucune réservation trouvée.</p>
</div>
@else

<div class="d-flex justify-content-center mt-5">
  {{ $reservations->links('pagination::bootstrap-5') }}
</div>

<div class="row g-4">
  @foreach($reservations as $r)
    <div class="card card-overview shadow-sm">
      <div class="card-body">
        <h6 class="card-title">R{{ $r->id }}</h6>
        
        <p class="h5 mb-1">
  {{ $r->nomSalle ?? 'Salle non renseignée' }}
</p>

<p>
  Demandeur :
  {{ $r->nom_demandeur 
     ?? optional($r->entreprise)->nomEntreprise
     ?? optional($r->association)->nomAssociation
     ?? '—' }}
</p>

<p>
  Téléphone :
  {{ $r->telephone 
     ?? optional($r->entreprise)->telephoneE 
     ?? optional($r->association)->telephoneA 
     ?? '—' }}
</p>

<p>
  Email :
  {{ $r->email 
     ?? optional($r->association)->email 
     ?? optional($r->user)->email 
     ?? '—' }}
</p>

<p class="small mb-2">
  Inscrit le: 
  {{ $r->dateInscription 
       ? $r->dateInscription->format('Y-m-d H:i') 
       : ($r->created_at ? $r->created_at->format('Y-m-d H:i') : '—') }}
</p>
        
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary view-res-btn" data-id="{{ $r->id }}">Voir</button>
            
          @auth
                        @can('delete reservation')
                          <div class="d-flex gap-2">
                            <form method="POST" action="{{ route('reservations.destroy', $r->id) }}" style="display:inline;">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer cette réservation ?')">Supprimer Réservation</button>
                            </form>
                          </div>
                        @endcan
                      @endauth


          @if($r->statut === 'en attente') <span class="badge bg-warning text-dark">En attente</span>@elseif($r->statut === 'bloqué') <span class="badge border-2 border-success text-dark" style="background-color: transparent;">En cours de traitement.....</span>@elseif($r->statut === 'confirmé') <span class="badge bg-success">Confirmée</span>@elseif($r->statut === 'refusé') <span class="badge bg-danger">Refusée</span>@elseif($r->statut === 'annulée') <span class="badge bg-secondary">Annulée</span>@endif
        </div>
      </div>
    </div>
@endforeach
</div>

<div class="d-flex justify-content-center mt-5">
  {{ $reservations->links('pagination::bootstrap-5') }}
</div>

@endif
</main>

        <footer class="text-muted small py-3">
        © 2026 GestionSalles — Interface admin
        </footer>
<!-- Script sidebar -->
<script>
        (function(){
  const sidebar = document.getElementById('mainSidebar');
  const toggle = document.getElementById('sidebarToggle');
  const content = document.querySelector('.content') || document.querySelector('main') || document.body;

  if (!sidebar || !toggle) return;

  // initial state from localStorage
  const saved = localStorage.getItem('sidebar-collapsed') === 'true';
  if (saved) {
    sidebar.classList.add('collapsed');
    content.classList.add('collapsed');
    toggle.setAttribute('aria-expanded', 'false');
    sidebar.setAttribute('aria-hidden', 'true');
  } else {
    toggle.setAttribute('aria-expanded', 'true');
    sidebar.setAttribute('aria-hidden', 'false');
  }

  toggle.addEventListener('click', () => {
    const isCollapsed = sidebar.classList.toggle('collapsed');
    content.classList.toggle('collapsed', isCollapsed);
    toggle.setAttribute('aria-expanded', String(!isCollapsed));
    sidebar.setAttribute('aria-hidden', String(isCollapsed));
    localStorage.setItem('sidebar-collapsed', String(isCollapsed));
  });

  // fermer/ouvrir avec Escape (utile si sidebar visible sur mobile)
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      const isCollapsed = sidebar.classList.contains('collapsed');
      if (!isCollapsed && window.innerWidth <= 991.98) {
        sidebar.classList.add('collapsed');
        content.classList.add('collapsed');
        toggle.setAttribute('aria-expanded', 'false');
        sidebar.setAttribute('aria-hidden', 'true');
      }
    }
  });
})();
  </script>

<!-- Modal de detail des reservations -->
<div class="modal fade" id="reservationModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Détails Réservation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="resContent">
          <p><strong>Salle demandée:</strong> <span id="resSalle">—</span></p>
          <p><strong>Date(s) de réservation:</strong> <span id="resDates">—</span></p>
          <p><strong>Demandeur :</strong> <span id="resNom">—</span></p>
          <p><strong>Motif de la réservation :</strong> <span id="resDetails">—</span></p>
          <p><strong>Email :</strong> <span id="resEmail">—</span></p>
          <p><strong>Téléphone :</strong> <span id="resPhone">—</span></p>
          
          <div class="col-lg-4">
            <div class="card shadow-sm">
              <div class="card-body">
              <h5 class="card-title">Détails du profil</h5>
              <div id="profileDetails">
                  <p>Aucune info d'entreprise/association liée.</p>
              </div>
              </div>
            </div>
          </div>

          <h6>Approvals</h6>
          <ul id="resApprovals">
            <li data-role="CC">CC: <span class="status">—</span></li>
            <li data-role="DFC">DFC: <span class="status">—</span></li>
            <li data-role="DG">DG: <span class="status">—</span></li>
          </ul>

          <div id="docWrapper" style="display:none;">
            <h6>Documents</h6>
              <div class="mb-2">
                <div id="cautionWrapper" style="display:none;">
                  <p><strong>Caution:</strong></p>
                  <img id="resCautionImg" src="" alt="Caution" style="max-width: 200px; max-height: 200px;">
                <br>
                </div>
                <a id="resAutorisationLink" class="btn btn-sm btn-outline-secondary me-2" target="_blank">Autorisation mairie</a>
                <a id="resDocumentForceLink" class="btn btn-sm btn-outline-secondary" target="_blank">Document de force</a>
              </div>
          </div>

        </div>
      </div>
      <div class="modal-footer">
        @can('accept reservation')
        <button id="step1Btn" class="btn btn-success d-none">Etape 1</button>
        <button id="approveBtn" class="btn btn-success d-none">Confirmer</button>
        @endcan
        @can('refuse reservation')
        <button id="refuseBtn" class="btn btn-danger d-none">Refuser</button>
        @endcan
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

<!-- Script JS -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
  window.currentUserRole = "{{ auth()->check() ? strtoupper(auth()->user()->role) : '' }}";
  window.currentUserId = "{{ auth()->id() ?? '' }}";

  document.querySelectorAll('.view-res-btn').forEach(btn=>{
    btn.addEventListener('click', async () => {
      const id = btn.dataset.id;
      const res = await fetch(`/reservations/${id}/json`);
      if (!res.ok) return alert('Erreur chargement');
      const data = await res.json();

      // Salle: use canonical salle_nom provided by API
      const salleName = data.salle_nom || (data.nomSalle || (data.salle && (data.salle.nom || data.salle.name))) || '—';
      const salleVille = data.salle_ville ? ` (${data.salle_ville})` : '';
      document.getElementById('resSalle').textContent = salleName + salleVille;

      // Demandeur: prefer reservation field, then related user prenom/name
      const demandeur = data.nom_demandeur || (data.user && (data.user.prenom || data.user.name)) || '—';
      document.getElementById('resNom').textContent = demandeur;

      // Details: prefer reservation field, then default to '—'
      const details = data.details || '—';
      document.getElementById('resDetails').textContent = details;

      // Email: prefer reservation email, then related user email
      const email = data.email || (data.user && data.user.email) || '—';
      document.getElementById('resEmail').textContent = email;

      // Téléphone: prefer reservation telephone, then related user telephone or phone
      const phone = data.telephone || (data.user && (data.user.telephone || data.user.phone)) || '—';
      document.getElementById('resPhone').textContent = phone;

      //dates
      const datesEl = document.getElementById('resDates');
if (data.reservationDates && data.reservationDates.length) {
  datesEl.innerHTML = data.reservationDates.map(slot => {
    const date = slot.reservation_date
      ? new Date(slot.reservation_date).toLocaleDateString('fr-FR')
      : '—';
    return `<div>${date} — ${slot.start_time} à ${slot.end_time}</div>`;
  }).join('');
} else {
  datesEl.textContent = data.reservation_date
    ? `${new Date(data.reservation_date).toLocaleDateString('fr-FR')} — ${data.start_time || '—'} à ${data.end_time || '—'}`
    : '—';
}

      //const detailsEl = document.getElementById('resDetails');
       // if (detailsEl) detailsEl.textContent = data.details ?? '—';
        //pour details
      const profileDetails = document.getElementById('profileDetails');
if (data.entreprise) {
  profileDetails.innerHTML = `
    <p><strong>Type :</strong> Entreprise</p>
    <p><strong>Forme :</strong> ${data.entreprise.typeEntreprise || '—'}</p>
    <p><strong>RCCM :</strong> ${data.entreprise.rccm || '—'}</p>
    <p><strong>IFU :</strong> ${data.entreprise.ifu || '—'}</p>
    <p><strong>Pays :</strong> ${data.entreprise.pays || '—'}</p>
    <p><strong>Ville :</strong> ${data.entreprise.ville || '—'}</p>
  `;
} else if (data.association) {
  profileDetails.innerHTML = `
    <p><strong>Type :</strong> Association</p>
    <p><strong>Forme :</strong> ${data.association.typeAssociation || '—'}</p>
    <p><strong>Recepisse :</strong> ${data.association.recepisse || '—'}</p>
    <p><strong>Pays :</strong> ${data.association.pays || '—'}</p>
    <p><strong>Ville :</strong> ${data.association.ville || '—'}</p>
  `;
} else {
  profileDetails.innerHTML = '<p>Aucune info d\'entreprise/association liée.</p>';
}

      // approvals
      const map = {
        'CC': {flag: data.approved_cc, by: data.approved_cc_by, at: data.approved_cc_at, user: data.approved_cc_by ? data.approved_cc_by : null},
        'DFC': {flag: data.approved_dfc, by: data.approved_dfc_by, at: data.approved_dfc_at},
        'DG': {flag: data.approved_dg, by: data.approved_dg_by, at: data.approved_dg_at},
        'ADMIN': {flag: data.approved_admin, by: data.approved_admin_by, at: data.approved_admin_at},
      };

      document.querySelectorAll('#resApprovals li').forEach(li=>{
        const role = li.dataset.role;
        const info = map[role];
        const el = li.querySelector('.status');
        if (info && info.flag) {
          // show approver name when provided by API, admin sees name else generic
          const nameField = {
            'CC': data.approved_cc_by_name,
            'DFC': data.approved_dfc_by_name,
            'DG': data.approved_dg_by_name,
            'ADMIN': data.approved_admin_by_name,
          }[role];
          if (nameField && (window.currentUserRole === 'ADMIN')) {
            el.textContent = 'Confirmé par ' + nameField + (info.at ? ' à '+ info.at : '');
          } else {
            el.textContent = 'Confirmé';
          }
        } else {
          el.textContent = '----';
        }
      });

      // PDF
      const autorisationUrl = data.entreprise_autorisation_url || data.association_autorisation_url;
      const documentForceUrl = data.entreprise_document_force_url || data.association_document_force_url;
      const cautionUrl = data.entreprise_caution_url || data.association_caution_url;

if (autorisationUrl || documentForceUrl || cautionUrl) {
  document.getElementById('docWrapper').style.display = 'block';

  const cautionWrapper = document.getElementById('cautionWrapper');
  if (cautionUrl) {
    cautionWrapper.style.display = 'block';
    document.getElementById('resCautionImg').src = cautionUrl;
  } else {
    cautionWrapper.style.display = 'none';
  }
  const autorisationLink = document.getElementById('resAutorisationLink');
  const documentForceLink = document.getElementById('resDocumentForceLink');

  if (autorisationUrl) {
    autorisationLink.href = autorisationUrl;
    autorisationLink.style.display = 'inline-block';
  } else {
    autorisationLink.style.display = 'none';
  }

  if (documentForceUrl) {
    documentForceLink.href = documentForceUrl;
    documentForceLink.style.display = 'inline-block';
  } else {
    documentForceLink.style.display = 'none';
  }
} else {
  document.getElementById('docWrapper').style.display = 'none';
}

      // Approve / Refuse button visibility (----)
const approveBtn = document.getElementById('approveBtn');
const step1Btn = document.getElementById('step1Btn');
const refuseBtn = document.getElementById('refuseBtn');
if(approveBtn){
  approveBtn.classList.add('d-none');
}
if(step1Btn){
  step1Btn.classList.add('d-none');
}
if(refuseBtn){
  refuseBtn.classList.add('d-none');
}

const allowed = ['CC','DFC','DG','ADMIN','RGS'];

    if(step1Btn && allowed.includes(window.currentUserRole) && data.statut === 'en attente') {
  step1Btn.classList.remove('d-none');
  step1Btn.onclick = async () => {
    step1Btn.disabled = true;
    try {
      const result = await step1(data.id);
      alert('Etape 1 effectuée avec succès');
      // Ferme le modal et rafraîchis la page
       const modal = bootstrap.Modal.getInstance(document.getElementById('reservationModal'));
      modal.hide();
      location.reload(); // Rafraîchis la page pour voir le statut mis à jour
    } catch (err) {
      alert(err.message || 'Erreur lors du refus');
      refuseBtn.disabled = false;
    }
  };}


 // Refuse visible pour tous les rôles autorisés
    if(refuseBtn && allowed.includes(window.currentUserRole) && data.statut === 'en attente'|| data.statut === 'confirmé'|| data.statut === 'bloqué') {
  refuseBtn.classList.remove('d-none');
  refuseBtn.onclick = async () => {
    refuseBtn.disabled = true;
    try {
      const result = await refuseReservation(data.id);
      alert('Réservation refusée avec succès');
      // Ferme le modal et rafraîchis la page
      const modal = bootstrap.Modal.getInstance(document.getElementById('reservationModal'));
      modal.hide();
      location.reload(); // Rafraîchis la page pour voir le statut mis à jour
    } catch (err) {
      alert(err.message || 'Erreur lors du refus');
      refuseBtn.disabled = false;
    }
  };}


if (allowed.includes(window.currentUserRole) && data.statut === 'en attente' || data.statut === 'bloqué') {
  const flagName = {
    'CC':'approved_cc','DFC':'approved_dfc','DG':'approved_dg','ADMIN':'approved_admin'
  }[window.currentUserRole];

  if (approveBtn && flagName && !data[flagName]) {
    approveBtn.classList.remove('d-none');
    approveBtn.onclick = async () => {
      approveBtn.disabled = true;
      try {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const resp = await fetch(`/reservations/${data.id}/approve`, {
          method: 'POST',
          headers: {'Content-Type':'application/json','X-CSRF-TOKEN': token,'Accept':'application/json'},
          body: JSON.stringify({})
        });
        const js = await resp.json().catch(()=>({}));
        if (!resp.ok) throw new Error(js.error || 'Erreur serveur');
        btn.click(); // refresh modal
      } catch (err) {
        alert(err.message);
        approveBtn.disabled = false;
      }
    };
  }


}

      // show modal
      const modalEl = new bootstrap.Modal(document.getElementById('reservationModal'));
      modalEl.show();
    });

    async function step1(id) {
  const token = document.querySelector('meta[name="csrf-token"]').content;
  const resp = await fetch(`/reservations/${id}/step1`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': token,
      'Accept': 'application/json'
    },
    body: JSON.stringify({})
  });

  const js = await resp.json().catch(() => ({}));
  if (!resp.ok) throw new Error(js.error || 'Erreur serveur');
  return js;
}

    async function refuseReservation(id) {
  const userRole = window.currentUserRole || '';
  const payload = {};
  
  if (userRole === 'ADMIN') {
    const reason = prompt("Entrez la raison du refus :");
    if (!reason) throw new Error('Raison requise');
    payload.motifRejet = reason;
  }
  
  const token = document.querySelector('meta[name="csrf-token"]').content;
  const resp = await fetch(`/reservations/${id}/refuse`, {
    method: 'POST',
    headers: {'Content-Type':'application/json','X-CSRF-TOKEN': token},
    body: JSON.stringify(payload),
  });
  
  const js = await resp.json().catch(()=>({}));
  if (!resp.ok) throw new Error(js.error || 'Erreur serveur');
  return js;
}
  });
</script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
