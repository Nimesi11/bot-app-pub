import styled from "styled-components";
import Modal from 'react-bootstrap/Modal';
import {Button} from "react-bootstrap";
import {useState} from "react";

const FormGroup = styled.div.attrs({
    className: 'form-group'
})`
  margin-bottom: 6px;
`

export function EditOffer({ showForm, closeForm, updateOffer, offer }) {
    const [name, setName] = useState(offer.name);
    const [url, setUrl] = useState(offer.offer_endpoint_url);

    return <Modal show={showForm} onHide={closeForm} >
        <Modal.Header closeButton>
            <Modal.Title>Редактирование оффера</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="botName">Название</label>
                <input type="text" className="form-control" id="botName" name="name"
                       value={name} onChange={e => setName(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Пиксель</label>
                <input type="text" className="form-control" id="botToken" name="token"
                       value={url} onChange={e => setUrl(e.target.value)} required/>
            </FormGroup>
        </Modal.Body>
        <Modal.Footer>
            <Button variant="secondary" onClick={closeForm}>
                Закрыть
            </Button>
            <Button variant="primary" onClick={() => updateOffer(offer.id, name, url)}>
                Обновить
            </Button>
        </Modal.Footer>
    </Modal>;
}