<style>
  .edit-form-card {
  border: 0;
  border-radius: 1.2rem;
  overflow: hidden;
  box-shadow: 0 10px 40px rgba(15, 23, 42, 0.08);
}

.edit-form-card .card-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  border-bottom: 0;
  padding: 2rem;
}

.form-section {
  padding: 2rem;
  border-bottom: 1px solid #e8eef7;
}

.form-section:last-child {
  border-bottom: 0;
}

.form-group label {
  font-weight: 700;
  color: #1f2937;
  margin-bottom: 0.75rem;
  text-transform: uppercase;
  font-size: 0.85rem;
  letter-spacing: 0.05em;
}

.form-control,
.form-select {
  background: #f8fbff;
  border: 2px solid #e8eef7;
  border-radius: 0.75rem;
  padding: 0.85rem 1rem;
  font-size: 0.95rem;
  transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.form-control:focus,
.form-select:focus {
  background: #fff;
  border-color: #667eea;
  box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

.form-text {
  font-size: 0.85rem;
  color: #6b7280;
  margin-top: 0.5rem;
}

.image-preview-wrapper {
  position: relative;
  display: inline-block;
  width: 100%;
  max-width: 300px;
}

.image-preview {
  width: 100%;
  height: 300px;
  object-fit: cover;
  border-radius: 1rem;
  border: 3px solid #e8eef7;
  background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 3rem;
  color: #d1d5db;
}

.image-upload-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.6);
  border-radius: 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.3s ease;
  cursor: pointer;
}

.image-preview-wrapper:hover .image-upload-overlay {
  opacity: 1;
}

.image-upload-text {
  color: #fff;
  font-weight: 700;
  text-align: center;
}

.form-file-input {
  display: none;
}

.btn-primary-modern {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border: 0;
  color: #fff;
  font-weight: 700;
  padding: 0.9rem 2rem;
  border-radius: 0.75rem;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-primary-modern:hover {
  transform: translateY(-2px);
  box-shadow: 0 15px 30px rgba(102, 126, 234, 0.3);
  color: #fff;
}

.btn-secondary-modern {
  background: #e5e7eb;
  border: 0;
  color: #374151;
  font-weight: 700;
  padding: 0.9rem 2rem;
  border-radius: 0.75rem;
  transition: background 0.2s ease;
}

.btn-secondary-modern:hover {
  background: #d1d5db;
  color: #1f2937;
}

.form-section-title {
  font-size: 1.1rem;
  font-weight: 700;
  color: #1f2937;
  margin-bottom: 1.5rem;
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.form-section-title i {
  color: #667eea;
  font-size: 1.3rem;
}

.status-badge {
  display: inline-block;
  padding: 0.5rem 1rem;
  border-radius: 999px;
  font-weight: 600;
  font-size: 0.85rem;
}

.status-badge.active {
  background: #d1fae5;
  color: #065f46;
}

.status-badge.archived {
  background: #fee2e2;
  color: #7f1d1d;
}

.form-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 2rem;
}
</style>