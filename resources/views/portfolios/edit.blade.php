<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .skill-item {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            background: #f8f9fa;
        }
        .btn-add-skill {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 25px;
        }
        .btn-remove-skill {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            border: none;
            border-radius: 25px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1>Edit Portfolio</h1>
        
        @if($portfolio->photo)
            <div class="mb-3">
                <img src="{{ asset('storage/' . $portfolio->photo) }}" 
                     alt="Current Photo" 
                     style="max-width: 200px; max-height: 200px;">
                <p class="text-muted">Foto saat ini</p>
            </div>
        @endif

        <form action="{{ route('portfolios.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" class="form-control" id="name" name="name" 
                       value="{{ $portfolio->name }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="3" required>{{ $portfolio->description }}</textarea>
            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">Ganti Foto</label>
                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                <div class="form-text">Kosongkan jika tidak ingin mengganti foto</div>
            </div>

            <div class="mb-3">
                <label for="cv_file" class="form-label">File CV (PDF)</label>
                <input type="file" class="form-control" id="cv_file" name="cv_file" accept=".pdf">
                <div class="form-text">Kosongkan jika tidak ingin mengganti CV</div>
                @if($portfolio->cv_file)
                    <div class="mt-2">
                        <a href="{{ asset('storage/' . $portfolio->cv_file) }}" target="_blank" class="btn btn-sm btn-success">
                            Lihat CV Saat Ini
                        </a>
                    </div>
                @endif
            </div>

            <div class="mb-3">
                <label for="education" class="form-label">Pendidikan</label>
                <textarea class="form-control" id="education" name="education" rows="3" required>{{ $portfolio->education }}</textarea>
            </div>

            <div class="mb-3">
                <label for="experience" class="form-label">Pengalaman</label>
                <textarea class="form-control" id="experience" name="experience" rows="3" required>{{ $portfolio->experience }}</textarea>
            </div>

            <!-- Skills Section dengan Dynamic Form -->
            <div class="mb-3">
                <label class="form-label">Skills & Persentase</label>
                <div id="skills-container">
                    <!-- Skills akan dimuat di sini -->
                </div>
                <button type="button" class="btn btn-add-skill text-white mt-2" onclick="addSkill()">
                    <i class="fas fa-plus me-2"></i>Tambah Skill
                </button>
                <input type="hidden" id="skills-data" name="skills" value="{{ $portfolio->skills }}">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('portfolios.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Load existing skills
        document.addEventListener('DOMContentLoaded', function() {
            const skillsData = "{{ $portfolio->skills }}";
            if (skillsData) {
                const skills = skillsData.split(',');
                skills.forEach(skill => {
                    if (skill.trim()) {
                        const skillParts = skill.split(':');
                        const skillName = skillParts[0].trim();
                        const skillPercent = skillParts[1] ? skillParts[1].trim() : '50';
                        addSkill(skillName, skillPercent);
                    }
                });
            } else {
                addSkill(); // Tambah satu skill kosong
            }
            updateSkillsData();
        });

        function addSkill(name = '', percent = '50') {
            const container = document.getElementById('skills-container');
            const skillId = Date.now(); // Unique ID
            
            const skillHtml = `
                <div class="skill-item" id="skill-${skillId}">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Nama Skill</label>
                            <input type="text" class="form-control skill-name" 
                                   value="${name}" 
                                   placeholder="Contoh: PHP, Laravel, JavaScript"
                                   onchange="updateSkillsData()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Persentase (%)</label>
                            <input type="number" class="form-control skill-percent" 
                                   value="${percent}" min="0" max="100"
                                   placeholder="0-100"
                                   onchange="updateSkillsData()">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="button" class="btn btn-remove-skill text-white w-100" 
                                    onclick="removeSkill(${skillId})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', skillHtml);
            updateSkillsData();
        }

        function removeSkill(skillId) {
            const skillElement = document.getElementById(`skill-${skillId}`);
            if (skillElement) {
                skillElement.remove();
                updateSkillsData();
            }
        }

        function updateSkillsData() {
            const skills = [];
            const skillItems = document.querySelectorAll('.skill-item');
            
            skillItems.forEach(item => {
                const name = item.querySelector('.skill-name').value.trim();
                const percent = item.querySelector('.skill-percent').value.trim();
                
                if (name) {
                    skills.push(`${name}:${percent}`);
                }
            });
            
            document.getElementById('skills-data').value = skills.join(',');
        }
    </script>
</body>
</html>