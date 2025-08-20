@extends('layouts.template')

@section('pageTitle')
Configuration
@endsection

@section('rightTitle')
Configuration
@endsection

@section('headerBlock')
<link rel="stylesheet" href="{{ URL::asset('css/configuration.css') }}">
<style>

</style>
@endsection

@section('content')
<div class="config-container">

  {{-- Add Class --}}
  <div class="config-card" id="add-class">
    <h2>Add Class</h2>
    <form action="{{ route('configuration.storeClass') }}" method="POST">
      @csrf
      <table class="form-table">
        <tr>
          <td class="input-cell">
            <input type="text" name="class_name" placeholder="Class Name" required />
          </td>
          <td class="button-cell">
            <button type="submit">Add</button>
          </td>
        </tr>
      </table>
    </form>
    <table class="dummy-table">
      <thead>
        <tr>
          <th>Name</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @if($classes->isEmpty())
        <tr>
          <td colspan="2" style="text-align:center; font-style: italic;">No data.</td>
        </tr>
        @else
        @foreach($classes as $class)
        <tr>
          <td>{{ $class->class_name }}</td>
          <td class="action-buttons">
            <button class="edit-btn" data-type="class" data-id="{{ $class->id }}" data-name="{{ $class->class_name }}">
              Edit
            </button>
            <button class="delete-btn" data-type="class" data-id="{{ $class->id }}"
              data-name="{{ $class->class_name }}">
              Delete
            </button>
          </td>
        </tr>
        @endforeach
        @endif
      </tbody>
    </table>
  </div>

  {{-- Add Group --}}
  <div class="config-card" id="add-group">
    <h2>Add Group</h2>
    <form action="{{ route('configuration.storeGroup') }}" method="POST">
      @csrf
      <table class="form-table">
        <tr>
          <td class="input-cell">
            <input type="text" name="group_name" placeholder="Student Group" required />
          </td>
          <td class="button-cell">
            <button type="submit">Add</button>
          </td>
        </tr>
      </table>
    </form>
    <table class="dummy-table">
      <thead>
        <tr>
          <th>Name</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @if($groups->isEmpty())
        <tr>
          <td colspan="2" style="text-align:center; font-style: italic;">No data.</td>
        </tr>
        @else
        @foreach($groups as $group)
        <tr>
          <td>{{ $group->group_name }}</td>
          <td class="action-buttons">
            <button class="edit-btn" data-type="group" data-id="{{ $group->id }}" data-name="{{ $group->group_name }}">
              Edit
            </button>
            <button class="delete-btn" data-type="group" data-id="{{ $group->id }}"
              data-name="{{ $group->group_name }}">
              Delete
            </button>
          </td>
        </tr>
        @endforeach
        @endif
      </tbody>
    </table>
  </div>

  {{-- Add Session --}}
  <div class="config-card" id="add-session">
    <h2>Add Session</h2>
    <form action="{{ route('configuration.storeSession') }}" method="POST">
      @csrf
      <table class="form-table">
        <tr>
          <td class="input-cell">
            <input type="text" name="session_name" placeholder="e.g. 7:00AM - 8:30AM" required />
          </td>
          <td class="button-cell">
            <button type="submit">Add</button>
          </td>
        </tr>
      </table>
    </form>
    <table class="dummy-table">
      <thead>
        <tr>
          <th>Name</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @if($sessions->isEmpty())
        <tr>
          <td colspan="2" style="text-align:center; font-style: italic;">No data.</td>
        </tr>
        @else
        @foreach($sessions as $session)
        <tr>
          <td>{{ $session->session_name }}</td>
          <td class="action-buttons">
            <button class="edit-btn" data-type="session" data-id="{{ $session->id }}"
              data-name="{{ $session->session_name }}">
              Edit
            </button>
            <button class="delete-btn" data-type="session" data-id="{{ $session->id }}"
              data-name="{{ $session->session_name }}">
              Delete
            </button>
          </td>
        </tr>
        @endforeach
        @endif
      </tbody>
    </table>
  </div>

  {{-- Add Subject --}}
  <div class="config-card" id="add-subject">
    <h2>Add Subject</h2>
    <form action="{{ route('configuration.storeSubject') }}" method="POST">
      @csrf
      <table class="form-table">
        <tr>
          <td class="input-cell">
            <input type="text" name="subject_name" placeholder="Subject Name" required />
          </td>
          <td class="button-cell">
            <button type="submit">Add</button>
          </td>
        </tr>
      </table>
    </form>
    <table class="dummy-table">
      <thead>
        <tr>
          <th>Name</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @if($subjects->isEmpty())
        <tr>
          <td colspan="2" style="text-align:center; font-style: italic;">No data.</td>
        </tr>
        @else
        @foreach($subjects as $subject)
        <tr>
          <td>{{ $subject->subject_name }}</td>
          <td class="action-buttons">
            <button class="edit-btn" data-type="subject" data-id="{{ $subject->id }}"
              data-name="{{ $subject->subject_name }}">
              Edit
            </button>
            <button class="delete-btn" data-type="subject" data-id="{{ $subject->id }}"
              data-name="{{ $subject->subject_name }}">
              Delete
            </button>
          </td>
        </tr>
        @endforeach
        @endif
      </tbody>
    </table>
  </div>

</div>

<!-- Toast container -->
<div id="toast-container"></div>

{{-- Toast messages from session --}}
@if(session('success'))
<script>
window.onload = () => {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  toast.classList.add('toast');
  toast.style.background = '#28a745';
  toast.textContent = @json(session('success'));
  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(100%)';
    setTimeout(() => container.removeChild(toast), 500);
  }, 3000);
};
</script>
@endif

@if(session('error'))
<script>
window.onload = () => {
  const container = document.getElementById('toast-container');
  const toast = document.createElement('div');
  toast.classList.add('toast');
  toast.style.background = '#dc3545';
  toast.textContent = @json(session('error'));
  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(100%)';
    setTimeout(() => container.removeChild(toast), 500);
  }, 3000);
};
</script>
@endif

<!-- Edit Modal -->
<div id="editModal" class="modal" role="dialog" aria-modal="true" aria-labelledby="editModalTitle" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="editModalTitle" class="modal-title">Edit Item</h5>
        <button type="button" class="btn-close" id="editModalCloseBtn" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body">
        <form id="editForm" method="POST" action="">
          @csrf
          <input type="hidden" name="_method" value="PUT" id="editMethodInput" />
          <input type="hidden" name="id" id="editId" />
          <div class="mb-3">
            <label for="editNameInput" class="form-label">Name</label>
            <input type="text" id="editNameInput" name="name" class="form-control" required />
          </div>
          <div id="editExtraInputContainer"></div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" id="editCancelBtn">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Changes</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="modal" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle"
  aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 id="deleteModalTitle" class="modal-title">Confirm Delete</h5>
        <button type="button" class="btn-close" id="deleteModalCloseBtn" aria-label="Close">&times;</button>
      </div>
      <div class="modal-body">
        <p id="deleteMessage"></p>
        <form id="deleteForm" method="POST" action="">
          @csrf
          @method('DELETE')
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" id="deleteCancelBtn">Cancel</button>
            <button type="submit" class="btn btn-danger">Delete</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
const inputNameMap = {
  class: 'class_name',
  group: 'group_name',
  session: 'session_name',
  subject: 'subject_name',
};

document.addEventListener('DOMContentLoaded', () => {
  // Modal elements
  const editModal = document.getElementById('editModal');
  const deleteModal = document.getElementById('deleteModal');

  const editModalCloseBtn = document.getElementById('editModalCloseBtn');
  const editCancelBtn = document.getElementById('editCancelBtn');
  const deleteModalCloseBtn = document.getElementById('deleteModalCloseBtn');
  const deleteCancelBtn = document.getElementById('deleteCancelBtn');

  const editForm = document.getElementById('editForm');
  const editIdInput = document.getElementById('editId');
  const editNameInput = document.getElementById('editNameInput');
  const editMethodInput = document.getElementById('editMethodInput');
  const editExtraInputContainer = document.getElementById('editExtraInputContainer');

  const deleteForm = document.getElementById('deleteForm');
  const deleteMessage = document.getElementById('deleteMessage');

  // Open edit modal
  document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const type = btn.dataset.type;
      const id = btn.dataset.id;
      const name = btn.dataset.name;

      editModal.classList.add('show');
      editModal.setAttribute('aria-hidden', 'false');

      // Set form action dynamically
      editForm.action = `/configuration/update-${type}/${id}`;
      editMethodInput.value = 'PUT';
      editIdInput.value = id;
      editNameInput.value = name;

      // Change input 'name' attribute dynamically for Laravel validation
      editNameInput.name = inputNameMap[type] || 'name';

      // Clear extra inputs (optional)
      editExtraInputContainer.innerHTML = '';
    });
  });

  // Close edit modal
  [editModalCloseBtn, editCancelBtn].forEach(btn => {
    btn.addEventListener('click', () => {
      editModal.classList.remove('show');
      editModal.setAttribute('aria-hidden', 'true');
    });
  });

  // Open delete modal
  document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const type = btn.dataset.type;
      const id = btn.dataset.id;
      const name = btn.dataset.name;

      deleteModal.classList.add('show');
      deleteModal.setAttribute('aria-hidden', 'false');

      deleteMessage.textContent = `Are you sure you want to delete ${type}: "${name}"?`;
      deleteForm.action = `/configuration/delete-${type}/${id}`;
    });
  });

  // Close delete modal
  [deleteModalCloseBtn, deleteCancelBtn].forEach(btn => {
    btn.addEventListener('click', () => {
      deleteModal.classList.remove('show');
      deleteModal.setAttribute('aria-hidden', 'true');
    });
  });

  // Close modals when clicking outside modal content
  window.addEventListener('click', e => {
    if (e.target === editModal) {
      editModal.classList.remove('show');
      editModal.setAttribute('aria-hidden', 'true');
    }
    if (e.target === deleteModal) {
      deleteModal.classList.remove('show');
      deleteModal.setAttribute('aria-hidden', 'true');
    }
  });
});
</script>
@endsection