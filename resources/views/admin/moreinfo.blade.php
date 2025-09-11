<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>More Info Submissions - Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      font-family: 'Inter', 'Segoe UI', sans-serif;
      min-height: 100vh;
      color: white;
    }

    .admin-container {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(15px);
      border-radius: 15px;
      padding: 30px;
      margin: 20px auto;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .table-dark {
      background: rgba(0, 0, 0, 0.3);
      border-radius: 10px;
      overflow: hidden;
    }

    .table-dark th {
      background: rgba(0, 0, 0, 0.5);
      border-color: rgba(255, 255, 255, 0.2);
      color: white;
    }

    .table-dark td {
      border-color: rgba(255, 255, 255, 0.1);
      color: rgba(255, 255, 255, 0.9);
    }

    .badge-topic {
      background: linear-gradient(45deg, #667eea, #764ba2);
      color: white;
      padding: 5px 10px;
      border-radius: 15px;
      font-size: 0.8em;
    }

    .badge-experience {
      background: rgba(255, 255, 255, 0.2);
      color: white;
      padding: 3px 8px;
      border-radius: 10px;
      font-size: 0.75em;
    }

    .message-preview {
      max-width: 200px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .btn-view {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
      color: white;
      border-radius: 8px;
      padding: 5px 10px;
      font-size: 0.8em;
    }

    .btn-view:hover {
      background: rgba(255, 255, 255, 0.3);
      color: white;
    }

    .stats-card {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      margin-bottom: 20px;
    }

    .stats-number {
      font-size: 2rem;
      font-weight: bold;
      color: #fff;
    }

    .stats-label {
      color: rgba(255, 255, 255, 0.8);
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

<div class="container-fluid mt-4">
  <div class="admin-container">
    <div class="row mb-4">
      <div class="col-md-8">
        <h2><i class="fas fa-database"></i> More Info Submissions</h2>
        <p class="text-muted">View all form submissions from the More Info page</p>
      </div>
      <div class="col-md-4">
        <div class="stats-card">
          <div class="stats-number">{{ $submissions->count() }}</div>
          <div class="stats-label">Total Submissions</div>
        </div>
      </div>
    </div>

    @if($submissions->count() > 0)
    <div class="table-responsive">
      <table class="table table-dark table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Topic</th>
            <th>Experience</th>
            <th>Message Preview</th>
            <th>Submitted</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($submissions as $submission)
          <tr>
            <td>{{ $submission->id }}</td>
            <td>{{ $submission->name }}</td>
            <td>{{ $submission->email }}</td>
            <td><span class="badge-topic">{{ $submission->topic }}</span></td>
            <td><span class="badge-experience">{{ $submission->experience }}</span></td>
            <td>
              <div class="message-preview" title="{{ $submission->message }}">
                {{ Str::limit($submission->message, 50) }}
              </div>
            </td>
            <td>{{ $submission->created_at->format('M d, Y H:i') }}</td>
            <td>
              <button class="btn btn-view btn-sm" onclick="showFullMessage({{ $submission->id }}, '{{ addslashes($submission->message) }}')">
                <i class="fas fa-eye"></i> View
              </button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
    <div class="text-center py-5">
      <i class="fas fa-inbox fa-3x mb-3" style="color: rgba(255,255,255,0.5);"></i>
      <h4>No Submissions Yet</h4>
      <p class="text-muted">Form submissions will appear here once users start submitting the More Info form.</p>
    </div>
    @endif

    <div class="mt-4 text-center">
      <a href="{{ route('moreinfo') }}" class="btn btn-primary">
        <i class="fas fa-arrow-left"></i> Back to More Info Page
      </a>
    </div>
  </div>
</div>

<!-- Modal for Full Message -->
<div class="modal fade" id="messageModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="background: rgba(0,0,0,0.9); color: white; border: 1px solid rgba(255,255,255,0.2);">
      <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.2);">
        <h5 class="modal-title">Full Message</h5>
        <button type="button" class="close" data-dismiss="modal" style="color: white;">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p id="fullMessageContent"></p>
      </div>
      <div class="modal-footer" style="border-top: 1px solid rgba(255,255,255,0.2);">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function showFullMessage(id, message) {
  document.getElementById('fullMessageContent').innerText = message;
  $('#messageModal').modal('show');
}
</script>

</body>
</html>
