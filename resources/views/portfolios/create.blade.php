<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Tambah Portfolio Baru</h1>
        
        <form action="{{ route('portfolios.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">Foto</label>
                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
            </div>

            <div class="mb-3">
                <label for="cv_file" class="form-label">Upload CV (PDF)</label>
                <input type="file" class="form-control" id="cv_file" name="cv_file" accept=".pdf">
            </div>

            <div class="mb-3">
                <label for="education" class="form-label">Pendidikan</label>
                <textarea class="form-control" id="education" name="education" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label for="experience" class="form-label">Pengalaman</label>
                <textarea class="form-control" id="experience" name="experience" rows="3" required></textarea>
            </div>

            <!-- Skills Section dengan Dynamic Form -->
<div class="mb-3">
    <label class="form-label">Skills & Persentase</label>
    <div id="skills-container">
        <!-- Skills akan dimuat di sini -->
    </div>
    <button type="button" class="btn btn-success mt-2" onclick="addSkill()">
        <i class="fas fa-plus me-2"></i>Tambah Skill
    </button>
    <input type="hidden" id="skills-data" name="skills" value="">
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        addSkill(); // Tambah satu skill kosong saat pertama kali
        updateSkillsData();
    });

    function addSkill(name = '', percent = '50') {
        const container = document.getElementById('skills-container');
        const skillId = Date.now();
        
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
                        <button type="button" class="btn btn-danger w-100" 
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

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('portfolios.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>