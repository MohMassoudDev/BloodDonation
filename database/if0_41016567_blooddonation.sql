-- إنشاء قاعدة البيانات
CREATE DATABASE BloodDonation;

-- استخدام قاعدة البيانات
USE BloodDonation;

-- إنشاء جدول المتبرعين
CREATE TABLE Donors (
    DonorID INT PRIMARY KEY AUTO_INCREMENT,
    FullName VARCHAR(100) NOT NULL,
    DateOfBirth DATE,
    BloodType VARCHAR(3),
    PhoneNumber VARCHAR(15),
    Email VARCHAR(100),
    Address VARCHAR(255)
);

-- إنشاء جدول التبرعات
CREATE TABLE Donations (
    DonationID INT PRIMARY KEY AUTO_INCREMENT,
    DonorID INT,
    DonationDate DATE,
    AmountDonated DECIMAL(5,2),
    Notes TEXT,
    FOREIGN KEY (DonorID) REFERENCES Donors(DonorID)
);

-- إنشاء جدول المستفيدين
CREATE TABLE Recipients (
    RecipientID INT PRIMARY KEY AUTO_INCREMENT,
    FullName VARCHAR(100) NOT NULL,
    RequiredBloodType VARCHAR(3),
    PhoneNumber VARCHAR(15),
    Email VARCHAR(100),
    Address VARCHAR(255),
    Notes TEXT
);

-- إنشاء جدول المناطق
CREATE TABLE Regions (
    RegionID INT PRIMARY KEY AUTO_INCREMENT,
    RegionName VARCHAR(100) NOT NULL
);

-- إنشاء جدول المستشفيات
CREATE TABLE Hospitals (
    HospitalID INT PRIMARY KEY AUTO_INCREMENT,
    HospitalName VARCHAR(100) NOT NULL,
    RegionID INT,
    Address VARCHAR(255),
    PhoneNumber VARCHAR(15),
    FOREIGN KEY (RegionID) REFERENCES Regions(RegionID)
);

-- إنشاء جدول الأقسام
CREATE TABLE Departments (
    DepartmentID INT PRIMARY KEY AUTO_INCREMENT,
    DepartmentName VARCHAR(100) NOT NULL,
    HospitalID INT,
    Notes TEXT,
    FOREIGN KEY (HospitalID) REFERENCES Hospitals(HospitalID)
);


