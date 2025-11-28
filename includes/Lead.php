<?php
/**
 * Lead Model Class
 * Lead Management CMS
 */

require_once '../config/config.php';

class Lead {
    private $conn;
    private $table_name = "leads";

    public $id;
    public $user_id;
    public $first_name;
    public $last_name;
    public $email;
    public $phone;
    public $company;
    public $position;
    public $source;
    public $status;
    public $notes;
    public $follow_up_date;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Create new lead
     */
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id=:user_id, first_name=:first_name, last_name=:last_name, 
                      email=:email, phone=:phone, company=:company, position=:position,
                      source=:source, status=:status, notes=:notes, follow_up_date=:follow_up_date";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->company = htmlspecialchars(strip_tags($this->company));
        $this->position = htmlspecialchars(strip_tags($this->position));
        $this->source = htmlspecialchars(strip_tags($this->source));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->notes = htmlspecialchars(strip_tags($this->notes));
        $this->follow_up_date = htmlspecialchars(strip_tags($this->follow_up_date));

        // Bind values
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":company", $this->company);
        $stmt->bindParam(":position", $this->position);
        $stmt->bindParam(":source", $this->source);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":notes", $this->notes);
        $stmt->bindParam(":follow_up_date", $this->follow_up_date);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Read all leads for a user
     */
    public function read($user_id, $search = '', $status_filter = '', $limit = 50, $offset = 0) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = :user_id";
        
        // Add search conditions
        if (!empty($search)) {
            $query .= " AND (first_name LIKE :search OR last_name LIKE :search OR company LIKE :search OR email LIKE :search)";
        }
        
        // Add status filter
        if (!empty($status_filter)) {
            $query .= " AND status = :status_filter";
        }
        
        $query .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':user_id', $user_id);
        
        if (!empty($search)) {
            $search_param = "%{$search}%";
            $stmt->bindParam(':search', $search_param);
        }
        
        if (!empty($status_filter)) {
            $stmt->bindParam(':status_filter', $status_filter);
        }
        
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        return $stmt;
    }

    /**
     * Get single lead
     */
    public function read_single() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? AND user_id = ? LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->bindParam(2, $this->user_id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->first_name = $row['first_name'];
            $this->last_name = $row['last_name'];
            $this->email = $row['email'];
            $this->phone = $row['phone'];
            $this->company = $row['company'];
            $this->position = $row['position'];
            $this->source = $row['source'];
            $this->status = $row['status'];
            $this->notes = $row['notes'];
            $this->follow_up_date = $row['follow_up_date'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }
        return false;
    }

    /**
     * Update lead
     */
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET first_name=:first_name, last_name=:last_name, email=:email, 
                      phone=:phone, company=:company, position=:position, source=:source,
                      status=:status, notes=:notes, follow_up_date=:follow_up_date
                  WHERE id=:id AND user_id=:user_id";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->company = htmlspecialchars(strip_tags($this->company));
        $this->position = htmlspecialchars(strip_tags($this->position));
        $this->source = htmlspecialchars(strip_tags($this->source));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->notes = htmlspecialchars(strip_tags($this->notes));
        $this->follow_up_date = htmlspecialchars(strip_tags($this->follow_up_date));
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));

        // Bind values
        $stmt->bindParam(':first_name', $this->first_name);
        $stmt->bindParam(':last_name', $this->last_name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':company', $this->company);
        $stmt->bindParam(':position', $this->position);
        $stmt->bindParam(':source', $this->source);
        $stmt->bindParam(':status', $this->status);
        $stmt->bindParam(':notes', $this->notes);
        $stmt->bindParam(':follow_up_date', $this->follow_up_date);
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':user_id', $this->user_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Delete lead
     */
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ? AND user_id = ?";

        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));

        $stmt->bindParam(1, $this->id);
        $stmt->bindParam(2, $this->user_id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    /**
     * Get leads count for a user
     */
    public function count($user_id, $search = '', $status_filter = '') {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE user_id = :user_id";
        
        if (!empty($search)) {
            $query .= " AND (first_name LIKE :search OR last_name LIKE :search OR company LIKE :search OR email LIKE :search)";
        }
        
        if (!empty($status_filter)) {
            $query .= " AND status = :status_filter";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        
        if (!empty($search)) {
            $search_param = "%{$search}%";
            $stmt->bindParam(':search', $search_param);
        }
        
        if (!empty($status_filter)) {
            $stmt->bindParam(':status_filter', $status_filter);
        }
        
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    /**
     * Get leads by follow-up date
     */
    public function get_follow_ups($user_id, $date = null) {
        if ($date === null) {
            $date = date('Y-m-d');
        }
        
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE user_id = :user_id AND follow_up_date = :date 
                  ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':date', $date);
        $stmt->execute();
        
        return $stmt;
    }

    /**
     * Get status statistics
     */
    public function get_status_stats($user_id) {
        $query = "SELECT status, COUNT(*) as count FROM " . $this->table_name . " 
                  WHERE user_id = :user_id GROUP BY status";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        
        return $stmt;
    }
}
?>

