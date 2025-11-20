<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $portfolio->name }} - Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
        .profile-img {
            width: 200px;
            height: 200px;
            border: 5px solid white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .section-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            transition: transform 0.3s;
        }
        .section-card:hover {
            transform: translateY(-5px);
        }
        .section-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 1rem 1.5rem;
        }
        .btn-download {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-download:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        .btn-edit {
            background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-edit:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
        }
        .progress {
            height: 20px;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        .progress-bar {
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .skill-item {
            margin-bottom: 1.5rem;
        }
        .skill-name {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <div class="profile-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    @if($portfolio->photo)
                        <img src="{{ asset('storage/' . $portfolio->photo) }}" 
                             class="profile-img rounded-circle" 
                             alt="{{ $portfolio->name }}">
                    @else
                        <div class="profile-img rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto">
                            <i class="fas fa-user fa-4x text-muted"></i>
                        </div>
                    @endif
                </div>
                <div class="col-md-9">
                    <h1 class="display-4 fw-bold">{{ $portfolio->name }}</h1>
                    <p class="lead mb-4">{{ $portfolio->description }}</p>
                    
                    @if($portfolio->cv_file)
                        <a href="{{ route('portfolios.download-cv', $portfolio->id) }}" class="btn btn-download me-3">
                            <i class="fas fa-download me-2"></i>Download CV
                        </a>
                    @else
                        <span class="badge bg-warning text-dark p-3">
                            <i class="fas fa-exclamation-circle me-2"></i>CV belum diupload
                        </span>
                    @endif
                    
                    <a href="{{ route('portfolios.edit', $portfolio->id) }}" class="btn btn-edit">
                        <i class="fas fa-edit me-2"></i>Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Education Section -->
        <div class="section-card">
            <div class="section-header">
                <h3 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Pendidikan</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-university text-primary me-3 mt-1 fa-lg"></i>
                            <div>
                                <p class="mb-0 fs-5">{{ $portfolio->education }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Experience Section -->
        <div class="section-card">
            <div class="section-header">
                <h3 class="mb-0"><i class="fas fa-briefcase me-2"></i>Pengalaman Kerja</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-building text-success me-3 mt-1 fa-lg"></i>
                            <div>
                                <p class="mb-0 fs-5">{{ $portfolio->experience }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Skills Section -->
        <div class="section-card">
            <div class="section-header">
                <h3 class="mb-0"><i class="fas fa-code me-2"></i>Skills & Keahlian</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <!-- Format skills: PHP:70, Laravel:80, JavaScript:75 -->
                        @php
                            $skills = explode(',', $portfolio->skills);
                        @endphp
                        
                        @foreach($skills as $skill)
                            @php
                                $skillParts = explode(':', trim($skill));
                                $skillName = trim($skillParts[0]);
                                $skillPercent = isset($skillParts[1]) ? trim($skillParts[1]) : '50';
                            @endphp
                            
                            <div class="skill-item">
                                <div class="d-flex justify-content-between">
                                    <span class="skill-name">{{ $skillName }}</span>
                                    <span class="skill-percent">{{ $skillPercent }}%</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: {{ $skillPercent }}%" 
                                         aria-valuenow="{{ $skillPercent }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="text-center mt-4 mb-5">
            <a href="{{ route('portfolios.index') }}" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar Portfolio
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>