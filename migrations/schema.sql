CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,     
  email VARCHAR(255) NOT NULL UNIQUE,    
  password_hash VARCHAR(255) NOT NULL,   
  name VARCHAR(255),                     
  role ENUM('client','admin') NOT NULL DEFAULT 'client', 
  created_at DATETIME                    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE statuses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL             
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE tags (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL             
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица задач
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,     
  title VARCHAR(255) NOT NULL,           
  description TEXT,                      
  user_id INT NOT NULL,                  
  status_id INT,                         
  created_at DATETIME,
  updated_at DATETIME,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE, 
   
  FOREIGN KEY (status_id) REFERENCES statuses(id) ON DELETE SET NULL
   
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE task_tags (
  task_id INT NOT NULL,
  tag_id INT NOT NULL,
  PRIMARY KEY (task_id, tag_id),         

  FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
  
  FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE responses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  task_id INT NOT NULL,                  
  user_id INT,                           
  message TEXT,                          
  created_at DATETIME,

  FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    

  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO statuses (name)
VALUES ('ToDo'), ('InProgress'), ('Ready For Review'), ('Done');

INSERT INTO tags (name)
VALUES 
('tech issue'),
('tech question'),
('fatal error'),
('sales question');

INSERT INTO users (email, password_hash, name, role, created_at) VALUES
('admin@example.com', '$2b$12$CfLfsSwGWYWlgHzLfO/4mudjD9GgIDFy/iOjxXjekz3Us4KriBUR6', 'Admin', 'admin', NOW());

INSERT INTO users (email, password_hash, name, role, created_at) VALUES
('client@example.com', '$2b$12$LBJG5bKafVkqIdl8KW5rxOSNRIo2Ovc7eJ46L2nlV9YXVCKJ0.QQ.', 'Client User', 'client', NOW());