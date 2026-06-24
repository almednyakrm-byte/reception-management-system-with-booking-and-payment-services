CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE مواعيد (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE خدمات (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10, 2) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE موظفون (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_roles (
  user_id INT NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL,
  PRIMARY KEY (user_id, role),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE موظفون_خدمات (
  موظف_id INT NOT NULL,
  خدمات_id INT NOT NULL,
  PRIMARY KEY (موظف_id, خدمات_id),
  FOREIGN KEY (موظف_id) REFERENCES موظفون(id),
  FOREIGN KEY (خدمات_id) REFERENCES خدمات(id)
);

CREATE TABLE موظفون_مواعيد (
  موظف_id INT NOT NULL,
  مواعيد_id INT NOT NULL,
  PRIMARY KEY (موظف_id, مواعيد_id),
  FOREIGN KEY (موظف_id) REFERENCES موظفون(id),
  FOREIGN KEY (مواعيد_id) REFERENCES مواعيد(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO موظفون (name, email)
VALUES ('Employee 1', 'employee1@example.com');

INSERT INTO موظفون (name, email)
VALUES ('Employee 2', 'employee2@example.com');

INSERT INTO خدمات (title, description, price)
VALUES ('Service 1', 'This is service 1', 10.99);

INSERT INTO مواعيد (title, description, start_date, end_date)
VALUES ('Meeting 1', 'This is meeting 1', '2022-01-01', '2022-01-02');