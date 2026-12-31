CREATE DATABASE library_management
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_management;

CREATE TABLE Role (
    roleID      INT AUTO_INCREMENT PRIMARY KEY,
    roleName    VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255)
);

CREATE TABLE User (
    userID      INT AUTO_INCREMENT PRIMARY KEY,
    userName    VARCHAR(50)  NOT NULL UNIQUE,
    fullName    VARCHAR(100) NOT NULL,
    roleID      INT NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    phoneNumber VARCHAR(20)  UNIQUE,
    address     VARCHAR(255),
    status      ENUM('active','locked') NOT NULL DEFAULT 'active',
    FOREIGN KEY (roleID) REFERENCES Role(roleID)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE Category (
    categoryID   INT AUTO_INCREMENT PRIMARY KEY,
    categoryName VARCHAR(100) NOT NULL UNIQUE,
    description  VARCHAR(255)
);

CREATE TABLE Book (
    bookID          INT AUTO_INCREMENT PRIMARY KEY,
    bookName        VARCHAR(200) NOT NULL,
    categoryID      INT NOT NULL,
    authorName      VARCHAR(150) NOT NULL,
    publicationDate DATE,
    publishingHouse VARCHAR(150),
    image           VARCHAR(255),
    price           DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    status          ENUM('active','hidden') NOT NULL DEFAULT 'active',
    FOREIGN KEY (categoryID) REFERENCES Category(categoryID)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE Copy_Book (
    copyID   INT AUTO_INCREMENT PRIMARY KEY,
    bookID   INT NOT NULL,
    status   ENUM('available','reserved','borrowed','lost','damaged') NOT NULL DEFAULT 'available',
    location VARCHAR(100),
    FOREIGN KEY (bookID) REFERENCES Book(bookID)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE Booking (
    bookingID    INT AUTO_INCREMENT PRIMARY KEY,
    userID       INT NOT NULL,
    copyID       INT NOT NULL,
    requestDate  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    dateBorrowed DATE NULL,   -- có giá trị khi Admin duyệt
    dueDate      DATE NULL,   -- có giá trị khi Admin duyệt
    returnDate   DATE NULL,   -- có giá trị khi trả sách
    status       ENUM('pending','borrowed','returned','rejected') NOT NULL DEFAULT 'pending',
    FOREIGN KEY (userID) REFERENCES User(userID)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    FOREIGN KEY (copyID) REFERENCES Copy_Book(copyID)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE Save_Book (
    saveBookID INT AUTO_INCREMENT PRIMARY KEY,
    bookID     INT NOT NULL,
    userID     INT NOT NULL,
    saveDate   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bookID) REFERENCES Book(bookID)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (userID) REFERENCES User(userID)
        ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE (userID, bookID)
);

INSERT INTO Role (roleName, description) VALUES
    ('Admin',  'Quản trị thư viện'),
    ('Member', 'Thành viên mượn sách');