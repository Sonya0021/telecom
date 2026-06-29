
CREATE TABLE Access_rights
(
	ID_Access_rights     CHAR(18) NOT NULL,
	Name                 CHAR(18) NULL
);



ALTER TABLE Access_rights
ADD PRIMARY KEY (ID_Access_rights);



CREATE TABLE Application
(
	ID_Application       CHAR(18) NOT NULL,
	Connection_address   CHAR(18) NULL,
	Application_status   CHAR(18) NULL,
	ID_Personal          CHAR(18) NOT NULL,
	ID_position          CHAR(18) NOT NULL,
	ID_Services_cart     CHAR(18) NOT NULL,
	ID_Services          CHAR(18) NOT NULL,
	ID_Category          CHAR(18) NOT NULL,
	ID_Users             CHAR(18) NOT NULL,
	ID_Access_rights     CHAR(18) NOT NULL
);



ALTER TABLE Application
ADD PRIMARY KEY (ID_Application,ID_Personal,ID_position,ID_Services_cart,ID_Services,ID_Category,ID_Users,ID_Access_rights);



CREATE TABLE Category
(
	ID_Category          CHAR(18) NOT NULL,
	Name                 CHAR(18) NULL
);



ALTER TABLE Category
ADD PRIMARY KEY (ID_Category);



CREATE TABLE Personal
(
	ID_Personal          CHAR(18) NOT NULL,
	Full_name            CHAR(18) NULL,
	Address              CHAR(18) NULL,
	Phone                CHAR(18) NULL,
	Birth_date           CHAR(18) NULL,
	ID_position          CHAR(18) NOT NULL
);



ALTER TABLE Personal
ADD PRIMARY KEY (ID_Personal,ID_position);



CREATE TABLE Position
(
	ID_position          CHAR(18) NOT NULL,
	Name                 CHAR(18) NULL
);



ALTER TABLE Position
ADD PRIMARY KEY (ID_position);



CREATE TABLE Services
(
	ID_Services          CHAR(18) NOT NULL,
	Name                 CHAR(18) NULL,
	Description          CHAR(18) NULL,
	Price                CHAR(18) NULL,
	ID_Category          CHAR(18) NOT NULL
);



ALTER TABLE Services
ADD PRIMARY KEY (ID_Services,ID_Category);



CREATE TABLE Services_cart
(
	ID_Services_cart     CHAR(18) NOT NULL,
	Count                CHAR(18) NULL,
	ID_Services          CHAR(18) NOT NULL,
	ID_Category          CHAR(18) NOT NULL,
	ID_Users             CHAR(18) NOT NULL,
	ID_Access_rights     CHAR(18) NOT NULL
);



ALTER TABLE Services_cart
ADD PRIMARY KEY (ID_Services_cart,ID_Services,ID_Category,ID_Users,ID_Access_rights);



CREATE TABLE Users
(
	ID_Users             CHAR(18) NOT NULL,
	Phone                CHAR(18) NULL,
	Password             CHAR(18) NULL,
	ID_Access_rights     CHAR(18) NOT NULL
);



ALTER TABLE Users
ADD PRIMARY KEY (ID_Users,ID_Access_rights);



ALTER TABLE Application
ADD FOREIGN KEY R_4 (ID_Personal, ID_position) REFERENCES Personal (ID_Personal, ID_position);



ALTER TABLE Application
ADD FOREIGN KEY R_6 (ID_Services_cart, ID_Services, ID_Category, ID_Users, ID_Access_rights) REFERENCES Services_cart (ID_Services_cart, ID_Services, ID_Category, ID_Users, ID_Access_rights);



ALTER TABLE Application
ADD FOREIGN KEY R_7 (ID_Users, ID_Access_rights) REFERENCES Users (ID_Users, ID_Access_rights);



ALTER TABLE Personal
ADD FOREIGN KEY R_2 (ID_position) REFERENCES Position (ID_position);



ALTER TABLE Services
ADD FOREIGN KEY R_1 (ID_Category) REFERENCES Category (ID_Category);



ALTER TABLE Services_cart
ADD FOREIGN KEY R_3 (ID_Services, ID_Category) REFERENCES Services (ID_Services, ID_Category);



ALTER TABLE Services_cart
ADD FOREIGN KEY R_5 (ID_Users, ID_Access_rights) REFERENCES Users (ID_Users, ID_Access_rights);



ALTER TABLE Users
ADD FOREIGN KEY R_8 (ID_Access_rights) REFERENCES Access_rights (ID_Access_rights);


