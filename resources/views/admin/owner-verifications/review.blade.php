@extends('layouts.app')

@section('title', 'Owner Review - Admin')

@section('content')
<div class="wrap">
  @include('partials.navbar')

  <div class="screen active">
    <div class="cs">
      <div class="page-header">
        <div class="header-left">
          <h2>🔍 Owner Review</h2>
          <p>Review verification details for {{ $owner->name }}</p>
        </div>
        <div class="header-right">
          <a href="{{ route('admin.owner-verifications.index') }}" class="btn btn-back">
            ← Back to List
          </a>
        </div>
      </div>

  <!-- Owner Info Card -->
  <div class="review-card">
    <div class="card-header">
      <h3>👤 Owner Information</h3>
    </div>
    
    <div class="owner-details">
      <div class="detail-row">
        <span class="detail-label">Name:</span>
        <span class="detail-value">{{ $owner->name }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Email:</span>
        <span class="detail-value">{{ $owner->email }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Phone:</span>
        <span class="detail-value">{{ $owner->phone ?? 'Not provided' }}</span>
      </div>
      <div class="detail-row">
        <span class="detail-label">Address:</span>
        <span class="detail-value">{{ $owner->address ?? 'Not provided' }}</span>
      </div>
    </div>
  </div>

  <!-- Documents Card -->
  <div class="review-card">
    <div class="card-header">
      <h3>📁 Verification Documents</h3>
    </div>
    
    @if($owner->verificationDocuments->count())
      <div class="documents-list">
        @foreach($owner->verificationDocuments as $doc)
          <div class="document-item">
            <div class="doc-info">
              <div class="doc-type">{{ strtoupper($doc->type) }}</div>
              <div class="doc-date">Uploaded: {{ $doc->created_at->format('M d, Y') }}</div>
            </div>
            <a href="#" class="doc-link" onclick="openDocumentModal('{{ asset('storage/' . $doc->file_path) }}', '{{ strtoupper($doc->type) }}'); return false;">
              View Document
            </a>
          </div>
        @endforeach
      </div>
    @else
      <div class="empty-documents">
        <div class="empty-icon">📄</div>
        <h4>No Documents Uploaded</h4>
        <p>This owner hasn't uploaded any verification documents yet.</p>
      </div>
    @endif
  </div>

  <!-- Actions Card -->
  <div class="review-card actions-card">
    <div class="card-header">
      <h3>⚡ Review Action</h3>
    </div>
    
    <div class="action-content">
      <p class="action-description">
        Please review the provided documents and owner information before making a decision.
      </p>
      
      <div class="action-buttons">
        <form method="POST" action="{{ route('admin.owner-verifications.approve', $owner->id) }}" class="action-form">
          @csrf
          <button type="submit" class="btn btn-green btn-large">
            ✅ Approve Verification
          </button>
        </form>
        
        <form method="POST" action="{{ route('admin.owner-verifications.reject', $owner->id) }}" class="action-form">
          @csrf
          <button type="submit" class="btn btn-red btn-large">
            ❌ Reject Verification
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Bottom spacing for floating nav -->
  <div class="bottom-spacer"></div>
</div>

<!-- Document Modal -->
<div id="documentModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 id="modalTitle">Document Viewer</h3>
      <button class="modal-close" onclick="closeDocumentModal()">&times;</button>
    </div>
    <div class="modal-body">
      <img id="modalImage" src="" alt="Document" style="max-width: 100%; height: auto;">
    </div>
  </div>
</div>

  @include('partials.footer')
</div>
@endsection

@push('scripts')
<script>
function openDocumentModal(imageSrc, docType) {
  const modal = document.getElementById('documentModal');
  const modalImage = document.getElementById('modalImage');
  const modalTitle = document.getElementById('modalTitle');
  
  modalImage.src = imageSrc;
  modalTitle.textContent = docType + ' Document';
  modal.style.display = 'flex';
}

function closeDocumentModal() {
  const modal = document.getElementById('documentModal');
  modal.style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
  const modal = document.getElementById('documentModal');
  if (event.target == modal) {
    closeDocumentModal();
  }
}
</script>
@endpush

@push('styles')
<style>
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 1rem;
  gap: 1rem;
}

.header-left h2 {
  font-family: 'Syne', sans-serif;
  font-size: 1.35rem;
  font-weight: 800;
  color: var(--t1);
  margin-bottom: 0.25rem;
}

.header-left p {
  color: var(--t2);
  font-size: 0.8rem;
  margin: 0;
}

.btn-back {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  background: #2D7D4F;
  color: #fff;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 700;
  text-decoration: none;
  border: 2px solid #2D7D4F;
  box-shadow: 0 2px 8px rgba(45, 125, 79, 0.3);
  transition: all 0.2s;
  white-space: nowrap;
}

.btn-back:hover {
  background: #1f5c38;
  transform: translateY(-1px);
  text-decoration: none;
  color: #fff;
}

.review-card {
  background: #fff;
  border: 2px solid #2D7D4F;
  border-radius: 18px;
  padding: 1rem;
  margin-bottom: 1rem;
  box-shadow: 0 4px 16px rgba(45, 125, 79, 0.1);
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
  padding-bottom: 0.75rem;
  border-bottom: 1px solid rgba(242, 183, 5, 0.2);
}

.card-header h3 {
  font-family: 'Syne', sans-serif;
  font-size: 1.2rem;
  font-weight: 700;
  color: var(--t1);
  margin: 0;
}

.status-badge .badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  border-radius: 25px;
  position: absolute;
  top: 1rem;
  right: 1rem;
  z-index: 10;
  font-size: 0.8rem;
  font-weight: 700;
  border: 2px solid;
}

@media (max-width: 768px) {
  .status-badge .badge {
    position: static;
    top: auto;
    right: auto;
    margin-bottom: 0.5rem;
  }
}

.badge.pending {
  background: #2D7D4F;
  color: #fff;
  border-color: #2D7D4F;
  box-shadow: 0 2px 8px rgba(45, 125, 79, 0.3);
}

.badge.approved {
  background: #2D7D4F;
  color: #fff;
  border-color: #2D7D4F;
  box-shadow: 0 2px 8px rgba(45, 125, 79, 0.3);
}

.badge.not-verified {
  background: #C8102E;
  color: #fff;
  border-color: #C8102E;
  box-shadow: 0 2px 8px rgba(200, 16, 46, 0.3);
}

.owner-details {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.detail-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.75rem;
  background: rgba(255, 255, 255, 0.5);
  border-radius: 12px;
  border: 2px solid #2D7D4F;
}

.detail-label {
  font-weight: 700;
  color: #2D7D4F;
  font-size: 0.9rem;
}

.detail-value {
  color: var(--t1);
  font-weight: 600;
}

.documents-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.document-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem;
  background: rgba(255, 255, 255, 0.7);
  border: 2px solid #2D7D4F;
  border-radius: 12px;
  transition: transform 0.2s, box-shadow 0.2s;
}

.document-item:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(45, 125, 79, 0.2);
}

.doc-info {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.doc-type {
  font-size: 0.9rem;
  font-weight: 700;
  color: #2D7D4F;
}

.doc-date {
  font-size: 0.8rem;
  color: var(--t2);
}

.doc-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  color: #2D7D4F;
  text-decoration: none;
  font-weight: 600;
  font-size: 0.8rem;
  padding: 0.5rem 1rem;
  border-radius: 8px;
  background: rgba(45, 125, 79, 0.1);
  transition: background 0.2s;
  min-width: 140px;
  height: 36px;
  box-sizing: border-box;
}

.doc-link:hover {
  background: rgba(45, 125, 79, 0.2);
  text-decoration: none;
  color: #2D7D4F;
}

.empty-documents {
  text-align: center;
  padding: 2rem;
  color: var(--t2);
}

.empty-icon {
  font-size: 3rem;
  margin-bottom: 1rem;
}

.empty-documents h4 {
  font-family: 'Syne', sans-serif;
  font-size: 1.1rem;
  font-weight: 700;
  color: var(--t1);
  margin-bottom: 0.5rem;
}

.empty-documents p {
  font-size: 0.9rem;
  margin: 0;
}

.actions-card {
  border-left: 4px solid #2D7D4F;
}

.action-content {
  text-align: center;
}

.action-description {
  color: var(--t2);
  font-size: 0.9rem;
  margin-bottom: 2rem;
}

.action-buttons {
  display: flex;
  justify-content: center;
  gap: 1rem;
  flex-wrap: wrap;
}

.action-form {
  display: inline;
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  padding: 0.6rem 1.2rem;
  border-radius: 25px;
  font-size: 0.8rem;
  font-weight: 700;
  text-decoration: none;
  border: 2px solid transparent;
  cursor: pointer;
  transition: all 0.2s;
  text-align: center;
  box-shadow: 0 2px 8px rgba(45, 125, 79, 0.2);
  height: 36px;
  line-height: 1;
  white-space: nowrap;
  box-sizing: border-box;
  vertical-align: middle;
  min-width: 100px;
}

.btn:active {
  transform: scale(0.97);
}

.btn-large {
  padding: 0.6rem 1.2rem;
  font-size: 0.8rem;
  height: 36px;
  min-width: 100px;
}

/* Ensure a.btn and button.btn are identical */
a.btn, button.btn {
  margin: 0;
  font-family: inherit;
  font-size: 0.8rem;
  font-weight: 700;
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  height: 36px;
  box-sizing: border-box;
  vertical-align: middle;
  width: 180px;
  text-align: center;
}

a.btn {
  text-decoration: none;
  padding: 0.6rem 1.2rem;
  width: 180px;
}

button.btn {
  border: none;
  padding: 0.6rem 1.2rem;
  width: 180px;
}

.btn-green {
  background: linear-gradient(135deg, #2D7D4F, #1f5c38);
  color: #fff;
  border-color: #2D7D4F;
}

.btn-green:hover {
  background: linear-gradient(135deg, #1f5c38, #2D7D4F);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(45, 125, 79, 0.3);
}

.btn-red {
  background: linear-gradient(135deg, #C8102E, #a00c24);
  color: #fff;
  border-color: #C8102E;
}

.btn-red:hover {
  background: linear-gradient(135deg, #a00c24, #C8102E);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(200, 16, 46, 0.3);
}

.bottom-spacer {
  height: 100px;
  width: 100%;
}

/* Modal Styles */
.modal {
  display: none;
  position: fixed;
  z-index: 10000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.8);
  align-items: center;
  justify-content: center;
}

.modal-content {
  background: #fff;
  border: 2px solid #2D7D4F;
  border-radius: 18px;
  padding: 0;
  max-width: 90%;
  max-height: 90%;
  box-shadow: 0 8px 32px rgba(45, 125, 79, 0.3);
  overflow: hidden;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 1.5rem;
  border-bottom: 1px solid rgba(242, 183, 5, 0.2);
  background: rgba(255, 255, 255, 0.5);
}

.modal-header h3 {
  font-family: 'Syne', sans-serif;
  font-size: 1.2rem;
  font-weight: 700;
  color: var(--t1);
  margin: 0;
}

.modal-close {
  background: none;
  border: none;
  font-size: 1.5rem;
  color: var(--t2);
  cursor: pointer;
  padding: 0.5rem;
  border-radius: 50%;
  transition: all 0.2s;
}

.modal-close:hover {
  background: rgba(45, 125, 79, 0.1);
  color: #2D7D4F;
}

.modal-body {
  padding: 1.5rem;
  text-align: center;
  background: rgba(255, 255, 255, 0.3);
}

@media (max-width: 400px) {
  .documents-grid .documents-list {
    grid-template-columns: 1fr;
    grid-template-rows: repeat(3, auto) !important;
    gap: 0.3rem;
  }
  .documents-list {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }
  
  .document-item {
    padding: 0.8rem;
    font-size: 0.9rem;
  }
  
  .doc-link {
    font-size: 0.8rem;
    padding: 0.4rem 0.8rem;
    min-width: 120px;
    height: 32px;
  }
}

@media (max-width: 768px) {
  .modal-content {
    max-width: 95%;
    margin: 1rem;
  }
  
  .modal-header {
    padding: 0.75rem 1rem;
  }
  
  .modal-header h3 {
    font-size: 1rem;
  }
  
  .modal-body {
    padding: 1rem;
  }
  
  .admin-page {
    padding: 0.5rem;
  }
  
  .card-header {
    flex-direction: column;
    gap: 1rem;
    align-items: flex-start;
  }
  
  .detail-row {
    flex-direction: column;
    gap: 0.5rem;
    align-items: flex-start;
  }
  
  .document-item {
    flex-direction: column;
    gap: 1rem;
    align-items: stretch;
  }
  
  .action-buttons {
    flex-direction: column;
    align-items: stretch;
  }
}
</style>
@endpush