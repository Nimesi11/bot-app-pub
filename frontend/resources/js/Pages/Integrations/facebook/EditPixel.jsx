import styled from "styled-components";
import Modal from 'react-bootstrap/Modal';
import {Button} from "react-bootstrap";
import {useState} from "react";

const FormGroup = styled.div.attrs({
    className: 'form-group'
})`
  margin-bottom: 6px;
`

export function EditPixel({ showForm, closeForm, updatePixel, pixel }) {
    const [name, setName] = useState(pixel.name);
    const [pixelId, setPixelId] = useState(pixel.pixel_id);
    const [token, setToken] = useState(pixel.pixel_access_token);
    const [keitaroDomain, setKeitaroDomain] = useState(pixel.keitaro_url);
    const [keitaroToken, setKeitaroToken] = useState(pixel.keitaro_token);
    const [sub1, setSub1] = useState(pixel.sub1);
    const [sub2, setSub2] = useState(pixel.sub2);
    const [sub3, setSub3] = useState(pixel.sub3);

    return <Modal show={showForm} onHide={closeForm} >
        <Modal.Header closeButton>
            <Modal.Title>Редактирование пикселя</Modal.Title>
        </Modal.Header>
        <Modal.Body>
            <FormGroup>
                <label htmlFor="botName">Название</label>
                <input type="text" className="form-control" id="botName" name="name"
                       value={name} onChange={e => setName(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Пиксель</label>
                <input type="text" className="form-control" id="botToken" name="pixel"
                       value={pixelId} onChange={e => setPixelId(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Токен пикселя</label>
                <input type="text" className="form-control" id="botToken" name="pixelToken"
                       value={token} onChange={e => setToken(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Keitaro домен</label>
                <input type="text" className="form-control" id="botToken" name="keitaroDomain"
                       value={keitaroDomain} onChange={e => setKeitaroDomain(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botTimezone">keitaro токен</label>
                <input className="form-control" id="botTimezone" name="keitaroToken"
                        value={keitaroToken} onChange={e => setKeitaroToken(e.target.value)} required>
                </input>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Sub1</label>
                <input type="text" className="form-control" id="botToken" name="sub1"
                       value={sub1} onChange={e => setSub1(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Sub2</label>
                <input type="text" className="form-control" id="botToken" name="sub2"
                       value={sub2} onChange={e => setSub2(e.target.value)} required/>
            </FormGroup>
            <FormGroup>
                <label htmlFor="botToken">Sub3</label>
                <input type="text" className="form-control" id="botToken" name="sub3"
                       value={sub3} onChange={e => setSub3(e.target.value)} required/>
            </FormGroup>
        </Modal.Body>
        <Modal.Footer>
            <Button variant="secondary" onClick={closeForm}>
                Закрыть
            </Button>
            <Button variant="primary" onClick={() => updatePixel(pixel.id, name, pixelId, token, keitaroDomain, keitaroToken, sub1, sub2, sub3)}>
                Обновить
            </Button>
        </Modal.Footer>
    </Modal>;
}