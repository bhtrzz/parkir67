flowchart TD
    A[Visitor] --> B[Public Pages]
    B --> C[Home / Fitur / Lokasi / Kontak]
    B --> D[Login / Register]
    
    D --> E[Authentication]
    E --> F[Dashboard User]
    E --> G{isAdmin?}
    
    G -->|Yes| H[Admin Dashboard]
    G -->|No| F
    
    F --> I[Parkir Page]
    I --> J[Mulai Parkir]
    J --> K[Assign Slot]
    K --> L[Parkir Active]
    L --> M[Selesai Parkir]
    M --> N[Calculate Biaya]
    N --> O[Receipt / PDF]
    
    H --> P[Admin Routes]
    P --> Q[Parkirs Management]
    P --> R[Slots Management]
    P --> S[Users Management]
    P --> T[Audit Logs]
    P --> U[Reports & Export]
    
    Q --> V[View / Mark Paid / Delete]
    R --> W[CRUD Slots]
    S --> X[CRUD Users / Toggle Admin]
    T --> Y[View Logs]
    U --> Z[CSV Export / PDF Preview]