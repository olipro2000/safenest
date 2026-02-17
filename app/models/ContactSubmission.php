<?php
class ContactSubmission extends Model {
    protected $table = 'contact_submissions';

    public function getUnread() {
        return $this->where('is_read', 0);
    }

    public function markAsRead($id) {
        return $this->update($id, ['is_read' => 1]);
    }
}
